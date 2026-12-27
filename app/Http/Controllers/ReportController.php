<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\BusinessUnit;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Menampilkan halaman utama laporan.
     */
    public function index(Request $request)
    {
        $businessUnits = BusinessUnit::orderBy('name')->get();

        // Ambil filter periode
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);
        $unitId = $request->input('unit');

        // Query payroll
        $payrollQuery = Payroll::with([
            'employee.businessUnit',
            'employee.position',
            'items'
        ])
        ->where('period_month', $month)
        ->where('period_year', $year);

        // Filter unit bisnis jika dipilih
        if (!empty($unitId)) {
            $payrollQuery->whereHas('employee', function ($query) use ($unitId) {
                $query->where('business_unit_id', $unitId);
            });
        }

        $payrolls = $payrollQuery->get();

        // Ringkasan laporan
        $totalKaryawan = $payrolls->count();

        $totalGajiBersih = $payrolls->sum('net_amount');

        $totalSudahDiambil = $payrolls->sum('advance_amount');

        $totalSisaGaji = $payrolls->sum(function ($payroll) {
            return max(
                0,
                (int) $payroll->net_amount -
                (int) ($payroll->advance_amount ?? 0)
            );
        });

        $totalPotongan = $payrolls->sum('deduction_amount');

        $totalSanksi = $payrolls->sum('sanction_amount');

        return view('reports.index', compact(
            'businessUnits',
            'month',
            'year',
            'unitId',
            'payrolls',
            'totalKaryawan',
            'totalGajiBersih',
            'totalSudahDiambil',
            'totalSisaGaji',
            'totalPotongan',
            'totalSanksi'
        ));
    }


/**
 * Download laporan gaji per unit bisnis.
 */
public function unitPdf(Request $request)
{
    $filters = $request->validate([
        'month' => 'required|integer|between:1,12',
        'year' => 'required|integer|min:2020|max:2100',
        'unit' => 'required|integer|exists:business_units,id',
    ]);

    // Ambil informasi unit bisnis
    $unit = BusinessUnit::findOrFail($filters['unit']);

    // Ambil payroll berdasarkan periode dan unit
    $payrolls = Payroll::with([
        'employee.businessUnit',
        'employee.position',
        'items',
    ])
    ->where('period_month', $filters['month'])
    ->where('period_year', $filters['year'])
    ->whereHas('employee', function ($query) use ($filters) {
        $query->where('business_unit_id', $filters['unit']);
    })
    ->get()
    ->sortBy(function ($payroll) {
        return $payroll->employee->name ?? '';
    })
    ->values();

    // Buat PDF
    $pdf = Pdf::loadView('reports.pdf.unit', [
        'payrolls' => $payrolls,
        'unit' => $unit,
        'filters' => $filters,
    ])->setPaper('a4', 'landscape');

    // Nama file
    $filename = 'Laporan-Gaji-' .
        str_replace(' ', '-', $unit->name) .
        '-' . $filters['month'] .
        '-' . $filters['year'] . '.pdf';

    return $pdf->download($filename);
}



/**
 * Download seluruh slip gaji dalam satu PDF.
 */
public function slipsPdf(Request $request)
{
    $filters = $request->validate([
        'month' => 'required|integer|between:1,12',
        'year' => 'required|integer|min:2020|max:2100',
        'unit' => 'nullable|integer|exists:business_units,id',
    ]);

    $payrolls = Payroll::with([
        'employee.businessUnit',
        'employee.position',
        'items',
    ])
    ->where('period_month', $filters['month'])
    ->where('period_year', $filters['year'])
    ->when($filters['unit'] ?? null, function ($query, $unitId) {
        $query->whereHas('employee', function ($employeeQuery) use ($unitId) {
            $employeeQuery->where('business_unit_id', $unitId);
        });
    })
    ->get()
    ->sortBy(function ($payroll) {
        return $payroll->employee->name ?? '';
    })
    ->values();

    $pdf = Pdf::loadView('reports.pdf.slips', [
        'payrolls' => $payrolls,
        'filters' => $filters,
    ])->setPaper('a4', 'portrait');

    $filename = 'Gabungan-Slip-Gaji-'
        . $filters['month'] . '-'
        . $filters['year'] . '.pdf';

    return $pdf->download($filename);
}


/**
 * Download laporan gaji keseluruhan.
 */
public function overallPdf(Request $request)
{
    $filters = $request->validate([
        'month' => 'required|integer|between:1,12',
        'year' => 'required|integer|min:2020|max:2100',
        'unit' => 'nullable|integer|exists:business_units,id',
    ]);

    // Mengambil data payroll sesuai periode
    $payrolls = Payroll::with([
        'employee.businessUnit',
        'employee.position',
        'items',
    ])
    ->where('period_month', $filters['month'])
    ->where('period_year', $filters['year'])
    ->when($filters['unit'] ?? null, function ($query, $unitId) {
        $query->whereHas('employee', function ($employeeQuery) use ($unitId) {
            $employeeQuery->where('business_unit_id', $unitId);
        });
    })
    ->get()
    ->sortBy(function ($payroll) {
        return ($payroll->employee->businessUnit->name ?? '')
            . '|'
            . ($payroll->employee->name ?? '');
    })
    ->values();

    // Mengelompokkan payroll berdasarkan unit bisnis
    $groupedPayrolls = $payrolls->groupBy(function ($payroll) {
        return $payroll->employee->businessUnit->name
            ?? 'Tanpa Unit Bisnis';
    });

    // Membuat PDF
    $pdf = Pdf::loadView('reports.pdf.overall', [
        'payrolls' => $payrolls,
        'groupedPayrolls' => $groupedPayrolls,
        'filters' => $filters,
    ])->setPaper('a4', 'landscape');

    $filename = 'Laporan-Gaji-Keseluruhan-'
        . $filters['month'] . '-'
        . $filters['year'] . '.pdf';

    return $pdf->download($filename);
}

}
