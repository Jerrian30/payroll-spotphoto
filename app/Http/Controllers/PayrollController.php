<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Payroll;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\BusinessUnit;

class PayrollController extends Controller
{
    /**
     * READ: Daftar seluruh payroll
     */

public function index(Request $request)
{
    $request->validate([
        'month' => 'nullable|integer|between:1,12',
        'year' => 'nullable|integer|min:2020|max:2100',
        'business_unit_id' => 'nullable|exists:business_units,id',
    ]);

    $query = Payroll::with([
        'employee.businessUnit',
        'items',
    ]);

    // Filter bulan
    if ($request->filled('month')) {
        $query->where('period_month', $request->month);
    }

    // Filter tahun
    if ($request->filled('year')) {
        $query->where('period_year', $request->year);
    }

    // Filter unit bisnis
    if ($request->filled('business_unit_id')) {
        $query->whereHas('employee', function ($employeeQuery) use ($request) {
            $employeeQuery->where(
                'business_unit_id',
                $request->business_unit_id
            );
        });
    }

    $payrolls = $query
        ->orderByDesc('period_year')
        ->orderByDesc('period_month')
        ->latest('id')
        ->paginate(10)
        ->withQueryString();

    $businessUnits = BusinessUnit::where('is_active', true)
        ->orderBy('name')
        ->get();

    return view('payrolls.index', compact(
        'payrolls',
        'businessUnits'
    ));
}


    /**
     * CREATE: Form membuat payroll
     */
    public function create()
    {
        $employees = Employee::with('businessUnit', 'position')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('payrolls.create', compact('employees'));
    }

    /**
     * STORE: Menyimpan payroll baru
     */
    public function store(Request $request)
    {
        $validated = $this->validatePayroll($request);

        // Periksa apakah payroll sudah tersedia
        $existingPayroll = Payroll::where('employee_id', $validated['employee_id'])
            ->where('period_month', $validated['period_month'])
            ->where('period_year', $validated['period_year'])
            ->exists();

        if ($existingPayroll) {
            return back()
                ->withInput()
                ->with(
                    'duplicate_payroll',
                    'Slip gaji untuk karyawan dan periode tersebut sudah tersedia. Silakan edit slip yang sudah ada.'
                );
        }

        $employee = Employee::where('status', 'active')
            ->findOrFail($validated['employee_id']);

        $calculation = $this->calculatePayroll(
            $validated,
            $employee->weekday_rate,
            $employee->weekend_rate
        );

        // Validasi gaji yang sudah diambil
        $advanceAmount = (int) ($validated['advance_amount'] ?? 0);

        if ($advanceAmount > max(0, $calculation['net'])) {
            throw ValidationException::withMessages([
                'advance_amount' => 'Gaji yang sudah diambil tidak boleh melebihi gaji bersih.',
            ]);
        }

        DB::transaction(function () use (
            $validated,
            $employee,
            $calculation,
            $advanceAmount
        ) {
            $payroll = Payroll::create([
                'late_minutes' => $validated['late_minutes'],
                'employee_id' => $employee->id,
                'period_month' => $validated['period_month'],
                'period_year' => $validated['period_year'],

                'weekday_total_days' => $calculation['weekday_days'],
                'weekday_holidays' => $validated['weekday_holidays'],
                'weekday_paid_days' => $calculation['weekday_paid'],
                'weekday_rate' => $employee->weekday_rate,
                'weekday_total' => $calculation['weekday_total'],

                'weekend_total_days' => $calculation['weekend_days'],
                'weekend_holidays' => $validated['weekend_holidays'],
                'weekend_paid_days' => $calculation['weekend_paid'],
                'weekend_rate' => $employee->weekend_rate,
                'weekend_total' => $calculation['weekend_total'],

                'gross_amount' => $calculation['gross'],
                'deduction_amount' => $calculation['deductions'],
                'sanction_amount' => $calculation['sanctions'],
                'net_amount' => $calculation['net'],

                // Gaji yang sudah diambil
                'advance_amount' => $advanceAmount,

                'status' => 'draft',
            ]);

            foreach ($calculation['items'] as $item) {
                $payroll->items()->create($item);
            }
        });

        return redirect()
            ->route('payrolls.index')
            ->with('success', 'Slip gaji berhasil disimpan.');
    }

    /**
     * READ: Detail satu payroll
     */
    public function show(Payroll $payroll)
    {
        $payroll->load([
            'employee.businessUnit',
            'employee.position',
            'items'
        ]);

        return view('payrolls.show', compact('payroll'));
    }

    /**
     * UPDATE FORM: Menampilkan form edit
     */
    public function edit(Payroll $payroll)
    {
        $employees = Employee::with('businessUnit', 'position')
            ->where(function ($query) use ($payroll) {
                $query->where('status', 'active')
                    ->orWhere('id', $payroll->employee_id);
            })
            ->orderBy('name')
            ->get();

        $payroll->load('items');

        return view('payrolls.edit', compact(
            'payroll',
            'employees'
        ));
    }

    /**
     * UPDATE: Memperbarui payroll
     */
    public function update(Request $request, Payroll $payroll)
    {
        $validated = $this->validatePayroll($request);

        // Cek duplikasi, kecuali payroll yang sedang diedit
        $existingPayroll = Payroll::where('employee_id', $validated['employee_id'])
            ->where('period_month', $validated['period_month'])
            ->where('period_year', $validated['period_year'])
            ->where('id', '!=', $payroll->id)
            ->exists();

        if ($existingPayroll) {
            return back()
                ->withInput()
                ->with(
                    'duplicate_payroll',
                    'Karyawan tersebut sudah memiliki slip gaji pada periode yang dipilih.'
                );
        }

        $employee = Employee::where(function ($query) use ($payroll) {
            $query->where('status', 'active')
                ->orWhere('id', $payroll->employee_id);
        })
            ->findOrFail($validated['employee_id']);

        // Pertahankan snapshot tarif jika karyawan tidak berubah.
        // Jika karyawan diganti, gunakan tarif karyawan yang baru.
        $weekdayRate = $employee->id == $payroll->employee_id
            ? $payroll->weekday_rate
            : $employee->weekday_rate;

        $weekendRate = $employee->id == $payroll->employee_id
            ? $payroll->weekend_rate
            : $employee->weekend_rate;

        $calculation = $this->calculatePayroll(
            $validated,
            $weekdayRate,
            $weekendRate
        );

        // Validasi gaji yang sudah diambil
        $advanceAmount = (int) ($validated['advance_amount'] ?? 0);

        if ($advanceAmount > max(0, $calculation['net'])) {
            throw ValidationException::withMessages([
                'advance_amount' => 'Gaji yang sudah diambil tidak boleh melebihi gaji bersih.',
            ]);
        }

        DB::transaction(function () use (
            $validated,
            $payroll,
            $employee,
            $weekdayRate,
            $weekendRate,
            $calculation,
            $advanceAmount
        ) {
            $payroll->update([
                'late_minutes' => $validated['late_minutes'],
                'employee_id' => $employee->id,
                'period_month' => $validated['period_month'],
                'period_year' => $validated['period_year'],

                'weekday_total_days' => $calculation['weekday_days'],
                'weekday_holidays' => $validated['weekday_holidays'],
                'weekday_paid_days' => $calculation['weekday_paid'],
                'weekday_rate' => $weekdayRate,
                'weekday_total' => $calculation['weekday_total'],

                'weekend_total_days' => $calculation['weekend_days'],
                'weekend_holidays' => $validated['weekend_holidays'],
                'weekend_paid_days' => $calculation['weekend_paid'],
                'weekend_rate' => $weekendRate,
                'weekend_total' => $calculation['weekend_total'],

                'gross_amount' => $calculation['gross'],
                'deduction_amount' => $calculation['deductions'],
                'sanction_amount' => $calculation['sanctions'],
                'net_amount' => $calculation['net'],

                // Gaji yang sudah diambil
                'advance_amount' => $advanceAmount,
            ]);

            // Hapus rincian lama, lalu simpan rincian terbaru
            $payroll->items()->delete();

            foreach ($calculation['items'] as $item) {
                $payroll->items()->create($item);
            }
        });

        return redirect()
            ->route('payrolls.index')
            ->with('success', 'Slip gaji berhasil diperbarui.');
    }

    /**
     * DELETE: Menghapus payroll
     */
    public function destroy(Payroll $payroll)
    {
        DB::transaction(function () use ($payroll) {
            // Hapus rincian payroll terlebih dahulu
            $payroll->items()->delete();

            // Hapus data payroll
            $payroll->delete();
        });

        return redirect()
            ->route('payrolls.index')
            ->with('success', 'Slip gaji berhasil dihapus.');
    }

    /**
     * AJAX: Menghitung jumlah hari dalam bulan
     */
    public function calculateDays(Request $request)
    {
        $validated = $request->validate([
            'period_month' => 'required|integer|between:1,12',
            'period_year' => 'required|integer|min:2020|max:2100',
        ]);

        $date = Carbon::create(
            $validated['period_year'],
            $validated['period_month'],
            1
        );

        $weekday = 0;
        $weekend = 0;

        for ($day = 1; $day <= $date->daysInMonth; $day++) {
            $current = $date->copy()->day($day);

            if ($current->isWeekend()) {
                $weekend++;
            } else {
                $weekday++;
            }
        }

        return response()->json([
            'weekday_total_days' => $weekday,
            'weekend_total_days' => $weekend,
        ]);
    }

    /**
     * VALIDATION: Validasi data payroll
     */
    private function validatePayroll(Request $request): array
    {
        return $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'period_month' => 'required|integer|between:1,12',
            'period_year' => 'required|integer|min:2020|max:2100',

            'weekday_holidays' => 'required|integer|min:0',
            'weekend_holidays' => 'required|integer|min:0',
            'late_minutes' => 'required|integer|min:0',

            // Gaji yang sudah diambil
            'advance_amount' => 'nullable|integer|min:0',

            'items' => 'nullable|array',
            'items.*.type' => 'required|in:earning,deduction,sanction',
            'items.*.name' => 'required|string|max:255',
            'items.*.amount' => 'required|integer|min:0',
        ]);
    }

    /**
     * CALCULATION: Perhitungan seluruh komponen gaji
     */
    private function calculatePayroll(
        array $validated,
        $weekdayRate,
        $weekendRate
    ): array {
        $date = Carbon::create(
            $validated['period_year'],
            $validated['period_month'],
            1
        );

        $weekdayDays = 0;
        $weekendDays = 0;

        for ($day = 1; $day <= $date->daysInMonth; $day++) {
            $current = $date->copy()->day($day);

            if ($current->isWeekend()) {
                $weekendDays++;
            } else {
                $weekdayDays++;
            }
        }

        // Validasi jumlah hari libur
        if (
            $validated['weekday_holidays'] > $weekdayDays ||
            $validated['weekend_holidays'] > $weekendDays
        ) {
            throw ValidationException::withMessages([
                'weekday_holidays' =>
                    'Jumlah hari libur melebihi jumlah hari kalender.',
            ]);
        }

        $weekdayPaid = $weekdayDays - $validated['weekday_holidays'];
        $weekendPaid = $weekendDays - $validated['weekend_holidays'];

        $weekdayTotal = $weekdayPaid * $weekdayRate;
        $weekendTotal = $weekendPaid * $weekendRate;

        $basicTotal = $weekdayTotal + $weekendTotal;

        $items = $validated['items'] ?? [];

        $earnings = collect($items)
            ->where('type', 'earning')
            ->sum('amount');

        $deductions = collect($items)
            ->where('type', 'deduction')
            ->sum('amount');

        $sanctions = collect($items)
            ->where('type', 'sanction')
            ->sum('amount');

        $gross = $basicTotal + $earnings;
        $net = $gross - $deductions - $sanctions;

        return [
            'weekday_days' => $weekdayDays,
            'weekend_days' => $weekendDays,

            'weekday_paid' => $weekdayPaid,
            'weekend_paid' => $weekendPaid,

            'weekday_total' => $weekdayTotal,
            'weekend_total' => $weekendTotal,

            'earnings' => $earnings,
            'deductions' => $deductions,
            'sanctions' => $sanctions,

            'gross' => $gross,
            'net' => $net,

            'items' => $items,
        ];
    }

    /**
     * DOWNLOAD: PDF Slip Gaji
     */
    public function pdf(Payroll $payroll)
    {
        $payroll->load([
            'employee.businessUnit',
            'employee.position',
            'items'
        ]);

        $pdf = Pdf::loadView('payrolls.pdf', compact('payroll'))
            ->setPaper('a4', 'portrait');

        $employeeName = preg_replace(
            '/[^A-Za-z0-9_-]/',
            '_',
            $payroll->employee->name ?? 'Karyawan'
        );

        $filename = 'Slip-Gaji-' . $employeeName . '-'
            . $payroll->period_month . '-'
            . $payroll->period_year . '.pdf';

        return $pdf->download($filename);
    }
}
