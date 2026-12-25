<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\BusinessUnit;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->integer('year', now()->year);
        $unitId = $request->input('unit');

        // Ambil payroll berdasarkan tahun
        $payrollQuery = Payroll::with('employee.businessUnit')
            ->where('period_year', $year);

        if ($unitId && $unitId !== 'all') {
            $payrollQuery->whereHas('employee', function ($query) use ($unitId) {
                $query->where('business_unit_id', $unitId);
            });
        }

        $payrolls = $payrollQuery
            ->orderBy('period_month')
            ->orderBy('id')
            ->get();

        // Total payroll dan potongan
        $totalGaji = $payrolls->sum('net_amount');

        $totalPotongan = $payrolls->sum(function ($payroll) {
            return $payroll->deduction_amount
                + $payroll->sanction_amount;
        });

        // Jumlah karyawan aktif
        $employeeQuery = Employee::where('status', 'active');

        if ($unitId && $unitId !== 'all') {
            $employeeQuery->where('business_unit_id', $unitId);
        }

        $jumlahKaryawan = $employeeQuery->count();

        // Data grafik Januari sampai Desember
        $monthlyData = collect(range(1, 12))->map(function ($month) use ($payrolls) {
            return $payrolls
                ->where('period_month', $month)
                ->sum('net_amount');
        })->values();

        // Daftar unit bisnis untuk filter
        $businessUnits = BusinessUnit::orderBy('name')->get();

        return view('dashboard.index', compact(
            'year',
            'unitId',
            'payrolls',
            'totalGaji',
            'totalPotongan',
            'jumlahKaryawan',
            'monthlyData',
            'businessUnits'
        ));
    }
}
