<?php

namespace App\Services;

use App\Models\Payroll;
use App\Models\EomScore;

class EomScoringService
{

    public function calculate(
        int $month,
        int $year,
        ?int $unitId = null,
        ?int $positionId = null
    ): array
    {
        $payrollQuery = Payroll::with([
            'employee.businessUnit',
            'employee.position'
        ])
            ->where('period_month', $month)
            ->where('period_year', $year);

        if ($unitId) {
            $payrollQuery->whereHas('employee', function ($query) use ($unitId) {
                $query->where('business_unit_id', $unitId);
            });
        }

        if ($positionId) {
            $payrollQuery->whereHas('employee', function ($query) use ($positionId) {
                $query->where('position_id', $positionId);
            });
        }

        $payrolls = $payrollQuery->get();

        $manualScores = EomScore::where('period_month', $month)
            ->where('period_year', $year)
            ->get()
            ->keyBy('employee_id');

        $groups = $payrolls
            ->filter(function ($payroll) {
                return $payroll->employee !== null
                    && $payroll->employee->businessUnit !== null;
            })
            ->groupBy(function ($payroll) {
                return $payroll->employee->business_unit_id;
            });

        $results = [];

        foreach ($groups as $unitId => $unitPayrolls) {

            $employees = [];

            foreach ($unitPayrolls as $payroll) {

                $employee = $payroll->employee;

                // =====================================
                // 1. KEHADIRAN
                // Bobot 20%
                // =====================================

                $totalWorkdays =
                    (int) $payroll->weekday_total_days
                    + (int) $payroll->weekend_total_days;

                $totalAbsence =
                    (int) $payroll->weekday_holidays
                    + (int) $payroll->weekend_holidays;

                if ($totalWorkdays > 0) {
                    $attendanceScore = (
                        ($totalWorkdays - $totalAbsence)
                        / $totalWorkdays
                    ) * 100;
                } else {
                    $attendanceScore = 100;
                }

                $attendanceScore = $this->limitScore($attendanceScore);

                // =====================================
                // 2. KEDISIPLINAN
                // Bobot 15%
                // Pengurangan 5 poin per menit
                // =====================================

                $lateMinutes = (int) $payroll->late_minutes;

                $disciplineScore = 100 - ($lateMinutes * 5);

                $disciplineScore = $this->limitScore($disciplineScore);

                // =====================================
                // 3. TANGGUNG JAWAB
                // Bobot 15%
                // Pengurangan 1 poin per Rp5.000
                // =====================================

                $deductionAmount = (float) $payroll->deduction_amount;

                $responsibilityScore = 100 - (
                    $deductionAmount / 5000
                );

                $responsibilityScore = $this->limitScore(
                    $responsibilityScore
                );

                // =====================================
                // 4. KEPATUHAN SOP
                // Bobot 20%
                // Pengurangan 3 poin per Rp10.000
                // =====================================

                $sanctionAmount = (float) $payroll->sanction_amount;

                $sopScore = 100 - (
                    ($sanctionAmount / 10000) * 3
                );

                $sopScore = $this->limitScore($sopScore);

                // =====================================
                // 5. PENILAIAN MANUAL
                // Bobot masing-masing 10%
                // =====================================

                $manual = $manualScores->get($employee->id);

                $qualityScore = (int) ($manual->quality_score ?? 0);
                $serviceScore = (int) ($manual->service_score ?? 0);
                $initiativeScore = (int) ($manual->initiative_score ?? 0);

                // =====================================
                // 6. TOTAL SKOR EOM
                // =====================================

                $totalScore =
                    ($attendanceScore * 0.20)
                    + ($disciplineScore * 0.15)
                    + ($responsibilityScore * 0.15)
                    + ($sopScore * 0.20)
                    + ($qualityScore * 0.10)
                    + ($serviceScore * 0.10)
                    + ($initiativeScore * 0.10);

                $employees[] = [
                    'employee_id' => $employee->id,
                    'employee_name' => $employee->name,
                    'business_unit' => $employee->businessUnit->name,
                    'position' => $employee->position?->name ?? '-',

                    'raw' => [
                        'total_workdays' => $totalWorkdays,
                        'absence' => $totalAbsence,
                        'late_minutes' => $lateMinutes,
                        'deduction' => $deductionAmount,
                        'sanction' => $sanctionAmount,
                    ],

                    'scores' => [
                        'attendance' => round($attendanceScore, 2),
                        'discipline' => round($disciplineScore, 2),
                        'responsibility' => round($responsibilityScore, 2),
                        'sop' => round($sopScore, 2),
                        'quality' => $qualityScore,
                        'service' => $serviceScore,
                        'initiative' => $initiativeScore,
                    ],

                    'total_score' => round($totalScore, 2),
                ];
            }

            // Ranking tertinggi ke terendah
            usort($employees, function ($a, $b) {
                return $b['total_score'] <=> $a['total_score'];
            });

            $results[] = [
                'business_unit_id' => $unitId,
                'business_unit_name' =>
                    $unitPayrolls->first()->employee->businessUnit->name,
                'employees' => $employees,
            ];
        }

        return $results;
    }

    /**
     * Membatasi skor antara 0 sampai 100.
     */
    private function limitScore(float $score): float
    {
        return max(0, min(100, $score));
    }
}
