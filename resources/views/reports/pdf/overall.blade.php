
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <style>
        @page {
            size: A4 landscape;
            margin: 25px 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 8px;
            color: #1e293b;
        }

        .header {
            width: 100%;
            border-bottom: 3px solid #7f1d1d;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .brand {
            font-size: 20px;
            font-weight: bold;
            color: #7f1d1d;
        }

        .subtitle {
            font-size: 8px;
            color: #64748b;
            margin-top: 3px;
        }

        .report-title {
            font-size: 13px;
            font-weight: bold;
            margin-top: 8px;
        }

        .period {
            text-align: right;
            line-height: 1.6;
        }

        .section-title {
            font-size: 11px;
            font-weight: bold;
            margin-top: 16px;
            margin-bottom: 7px;
            color: #1e293b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #1e293b;
            color: white;
            padding: 7px 5px;
            text-align: left;
            font-size: 7px;
        }

        td {
            border: 1px solid #e2e8f0;
            padding: 6px 5px;
            font-size: 7px;
        }

        .right {
            text-align: right;
            white-space: nowrap;
        }

        .center {
            text-align: center;
        }

        .unit-heading {
            background: #e2e8f0;
            color: #1e293b;
            font-weight: bold;
            padding: 7px;
            margin-top: 13px;
            font-size: 9px;
        }

        .subtotal {
            background: #f1f5f9;
            font-weight: bold;
        }

        .grand-total {
            background: #7f1d1d;
            color: white;
            font-weight: bold;
        }

        .summary {
            width: 55%;
            margin-left: auto;
            margin-top: 15px;
        }

        .summary td {
            padding: 8px;
        }

        .footer {
            margin-top: 22px;
            border-top: 1px solid #e2e8f0;
            padding-top: 7px;
            text-align: center;
            color: #94a3b8;
            font-size: 7px;
        }
    </style>
</head>

<body>

@php
    $months = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    $rupiah = function ($value) {
        return 'Rp ' . number_format($value ?? 0, 0, ',', '.');
    };

    // Total keseluruhan
    $totalGajiPokok = $payrolls->sum(function ($p) {
        return $p->weekday_total + $p->weekend_total;
    });

    $totalPendapatan = $payrolls->sum(function ($p) {
        return $p->items
            ->where('type', 'earning')
            ->sum('amount');
    });

    $totalPotongan = $payrolls->sum('deduction_amount');
    $totalSanksi = $payrolls->sum('sanction_amount');
    $totalGajiBersih = $payrolls->sum('net_amount');
    $totalSudahDiambil = $payrolls->sum('advance_amount');

    $totalSisaGaji = $payrolls->sum(function ($p) {
        return max(
            0,
            (int) $p->net_amount -
            (int) ($p->advance_amount ?? 0)
        );
    });
@endphp


{{-- HEADER --}}
<table class="header">
    <tr>
        <td style="border:none;">
            <div class="brand">SPOTPHOTO</div>

            <div class="subtitle">
                PAYROLL MANAGEMENT SYSTEM
            </div>

            <div class="report-title">
                LAPORAN GAJI KESELURUHAN
            </div>
        </td>

        <td style="border:none;" class="period">
            <strong>PERIODE LAPORAN</strong><br>

            {{ $months[$filters['month']] }}
            {{ $filters['year'] }}

            <br><br>

            <strong>CAKUPAN</strong><br>

            {{ $filters['unit'] ? 'Unit Bisnis Terpilih' : 'Semua Unit Bisnis' }}
        </td>
    </tr>
</table>


{{-- RINGKASAN --}}
<div class="section-title">
    A. RINGKASAN KESELURUHAN
</div>

<table>
    <tr>
        <th>Jumlah Unit Bisnis</th>
        <th>Jumlah Slip Payroll</th>
        <th>Total Gaji Pokok</th>
        <th>Total Pendapatan Tambahan</th>
        <th>Total Potongan</th>
        <th>Total Sanksi</th>
    </tr>

    <tr>
        <td class="center">
            {{ $groupedPayrolls->count() }}
        </td>

        <td class="center">
            {{ $payrolls->count() }}
        </td>

        <td class="right">
            {{ $rupiah($totalGajiPokok) }}
        </td>

        <td class="right">
            {{ $rupiah($totalPendapatan) }}
        </td>

        <td class="right">
            {{ $rupiah($totalPotongan) }}
        </td>

        <td class="right">
            {{ $rupiah($totalSanksi) }}
        </td>
    </tr>
</table>


{{-- RINCIAN PER UNIT --}}
<div class="section-title">
    B. RINCIAN GAJI PER UNIT BISNIS
</div>

@foreach($groupedPayrolls as $unitName => $unitPayrolls)

    @php
        $unitGajiPokok = $unitPayrolls->sum(function ($p) {
            return $p->weekday_total + $p->weekend_total;
        });

        $unitPendapatan = $unitPayrolls->sum(function ($p) {
            return $p->items
                ->where('type', 'earning')
                ->sum('amount');
        });

        $unitPotongan = $unitPayrolls->sum('deduction_amount');
        $unitSanksi = $unitPayrolls->sum('sanction_amount');
        $unitGajiBersih = $unitPayrolls->sum('net_amount');
        $unitSudahDiambil = $unitPayrolls->sum('advance_amount');

        $unitSisaGaji = $unitPayrolls->sum(function ($p) {
            return max(
                0,
                (int) $p->net_amount -
                (int) ($p->advance_amount ?? 0)
            );
        });
    @endphp

    <div class="unit-heading">
        UNIT BISNIS: {{ strtoupper($unitName) }}
        &nbsp; | &nbsp;
        {{ $unitPayrolls->count() }} Karyawan
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%">No.</th>
                <th width="16%">Nama Karyawan</th>
                <th width="10%">Jabatan</th>
                <th class="right">Gaji Pokok</th>
                <th class="right">Tambahan</th>
                <th class="right">Potongan</th>
                <th class="right">Sanksi</th>
                <th class="right">Gaji Bersih</th>
                <th class="right">Sudah Diambil</th>
                <th class="right">Sisa Gaji</th>
            </tr>
        </thead>

        <tbody>
            @foreach($unitPayrolls as $index => $payroll)

                @php
                    $gajiPokok =
                        $payroll->weekday_total +
                        $payroll->weekend_total;

                    $tambahan = $payroll->items
                        ->where('type', 'earning')
                        ->sum('amount');

                    $sisaGaji = max(
                        0,
                        (int) $payroll->net_amount -
                        (int) ($payroll->advance_amount ?? 0)
                    );
                @endphp

                <tr>
                    <td class="center">
                        {{ $index + 1 }}
                    </td>

                    <td>
                        {{ $payroll->employee->name ?? '-' }}
                    </td>

                    <td>
                        {{ $payroll->employee->position->name ?? '-' }}
                    </td>

                    <td class="right">
                        {{ $rupiah($gajiPokok) }}
                    </td>

                    <td class="right">
                        {{ $rupiah($tambahan) }}
                    </td>

                    <td class="right">
                        {{ $rupiah($payroll->deduction_amount) }}
                    </td>

                    <td class="right">
                        {{ $rupiah($payroll->sanction_amount) }}
                    </td>

                    <td class="right">
                        {{ $rupiah($payroll->net_amount) }}
                    </td>

                    <td class="right">
                        {{ $rupiah($payroll->advance_amount) }}
                    </td>

                    <td class="right">
                        {{ $rupiah($sisaGaji) }}
                    </td>
                </tr>

            @endforeach

            {{-- SUBTOTAL UNIT --}}
            <tr class="subtotal">
                <td colspan="3">
                    SUBTOTAL {{ strtoupper($unitName) }}
                </td>

                <td class="right">
                    {{ $rupiah($unitGajiPokok) }}
                </td>

                <td class="right">
                    {{ $rupiah($unitPendapatan) }}
                </td>

                <td class="right">
                    {{ $rupiah($unitPotongan) }}
                </td>

                <td class="right">
                    {{ $rupiah($unitSanksi) }}
                </td>

                <td class="right">
                    {{ $rupiah($unitGajiBersih) }}
                </td>

                <td class="right">
                    {{ $rupiah($unitSudahDiambil) }}
                </td>

                <td class="right">
                    {{ $rupiah($unitSisaGaji) }}
                </td>
            </tr>

        </tbody>
    </table>

@endforeach


{{-- TOTAL KESELURUHAN --}}
<div class="section-title">
    C. TOTAL KESELURUHAN
</div>

<table>
    <tr>
        <th>Total Gaji Pokok</th>
        <th>Total Pendapatan Tambahan</th>
        <th>Total Potongan</th>
        <th>Total Sanksi</th>
        <th>Total Gaji Bersih</th>
        <th>Total Sudah Diambil</th>
        <th>Total Sisa Gaji</th>
    </tr>

    <tr class="grand-total">
        <td class="right">
            {{ $rupiah($totalGajiPokok) }}
        </td>

        <td class="right">
            {{ $rupiah($totalPendapatan) }}
        </td>

        <td class="right">
            {{ $rupiah($totalPotongan) }}
        </td>

        <td class="right">
            {{ $rupiah($totalSanksi) }}
        </td>

        <td class="right">
            {{ $rupiah($totalGajiBersih) }}
        </td>

        <td class="right">
            {{ $rupiah($totalSudahDiambil) }}
        </td>

        <td class="right">
            {{ $rupiah($totalSisaGaji) }}
        </td>
    </tr>
</table>


<div class="footer">
    SpotPhoto Payroll Management System |
    Dokumen laporan internal |
    Dicetak {{ now()->format('d/m/Y H:i') }}
</div>

</body>
</html>
