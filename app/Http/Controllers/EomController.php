<?php

namespace App\Http\Controllers;

use App\Models\EomScore;
use App\Models\Employee;
use App\Services\EomScoringService;
use Illuminate\Http\Request;

class EomController extends Controller
{
    public function index(Request $request, EomScoringService $scoringService)
    {
        $month = (int) $request->input('month', now()->month);
        $year = (int) $request->input('year', now()->year);

        $results = $scoringService->calculate($month, $year);

        return view('eom.index', compact(
            'results',
            'month',
            'year'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'period_month' => 'required|integer|min:1|max:12',
            'period_year' => 'required|integer|min:2000|max:2100',
            'quality_score' => 'required|integer|min:0|max:100',
            'service_score' => 'required|integer|min:0|max:100',
            'initiative_score' => 'required|integer|min:0|max:100',
        ]);

        $employee = Employee::findOrFail($validated['employee_id']);

        $hasPayroll = $employee->payrolls()
            ->where('period_month', $validated['period_month'])
            ->where('period_year', $validated['period_year'])
            ->exists();

        if (!$hasPayroll) {
            return back()->withErrors([
                'employee_id' => 'Karyawan belum memiliki data Payroll pada periode tersebut.',
            ])->withInput();
        }

        EomScore::updateOrCreate(
            [
                'employee_id' => $validated['employee_id'],
                'period_month' => $validated['period_month'],
                'period_year' => $validated['period_year'],
            ],
            [
                'quality_score' => $validated['quality_score'],
                'service_score' => $validated['service_score'],
                'initiative_score' => $validated['initiative_score'],
            ]
        );

        return redirect()
            ->route('eom.index', [
                'month' => $validated['period_month'],
                'year' => $validated['period_year'],
            ])
            ->with('success', 'Penilaian EOM berhasil disimpan.');
    }
}
