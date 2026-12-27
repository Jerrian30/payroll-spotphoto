
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <style>
        @page {
            margin: 25px 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #1e293b;
        }

        .header {
            border-bottom: 3px solid #7f1d1d;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }

        .brand {
            font-size: 20px;
            font-weight: bold;
            color: #7f1d1d;
            letter-spacing: 1px;
        }

        .subtitle {
            font-size: 10px;
            color: #64748b;
            margin-top: 4px;
        }

        .period {
            text-align: right;
            font-size: 10px;
            line-height: 1.6;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            margin-top: 15px;
            margin-bottom: 8px;
            color: #1e293b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #1e293b;
            color: white;
            padding: 8px 5px;
            text-align: left;
            font-size: 8px;
        }

        td {
            border: 1px solid #e2e8f0;
            padding: 7px 5px;
            font-size: 8px;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .total-row {
            background: #e2e8f0 !important;
            font-weight: bold;
        }

        .summary {
            width: 45%;
            margin-left: auto;
            margin-top: 18px;
        }

        .summary td {
            padding: 8px;
            font-size: 9px;
        }

        .summary-label {
            background: #f1f5f9;
        }

        .final-total {
            background: #7f1d1d;
            color: white;
            font-weight: bold;
        }

        .footer {
            margin-top: 25px;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
            font-size: 8px;
            color: #94a3b8;
            text-align: center;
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

    $totalGajiPokok = $payrolls->sum(function ($p) {
        return $p->weekday_total + $p->weekend_total;
    });

    $totalPendapatanTambahan = $payrolls->sum(function ($p) {
        return $p->items
            ->where('type', 'earning')
            ->sum('amount');
    });

    $totalGajiBersih = $payrolls->sum('net_amount');
    $totalPotongan = $payrolls->sum('deduction_amount');
    $totalSanksi = $payrolls->sum('sanction_amount');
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

            <div style="margin-top:8px; font-weight:bold;">
                LAPORAN GAJI PER UNIT BISNIS
            </div>
        </td>

        <td style="border:none;" class="period">
            <strong>PERIODE LAPORAN</strong><br>

            {{ $months[$filters['month']] }}
            {{ $filters['year'] }}

            <br><br>

            <strong>UNIT BISNIS</strong><br>
            {{ $unit->name }}
        </td>
    </tr>
</table>


{{-- RINCIAN KARYAWAN --}}
<div class="section-title">
    A. RINCIAN GAJI KARYAWAN
</div>

<table>
    <thead>
        <tr>
            <th width="3%" class="text-center">No</th>
            <th width="16%">Nama Karyawan</th>
            <th width="10%">Jabatan</th>
            <th class="text-right">Gaji Pokok</th>
            <th class="text-right">Tambahan</th>
            <th class="text-right">Potongan</th>
            <th class="text-right">Sanksi</th>
            <th class="text-right">Gaji Bersih</th>
            <th class="text-right">Sudah Diambil</th>
            <th class="text-right">Sisa Gaji</th>
        </tr>
    </thead>

    <tbody>
        @forelse($payrolls as $index => $payroll)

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
                <td class="text-center">
                    {{ $index + 1 }}
                </td>

                <td>
                    {{ $payroll->employee->name ?? '-' }}
                </td>

                <td>
                    {{ $payroll->employee->position->name ?? '-' }}
                </td>

                <td class="text-right">
                    {{ $rupiah($gajiPokok) }}
                </td>

                <td class="text-right">
                    {{ $rupiah($tambahan) }}
                </td>

                <td class="text-right">
                    {{ $rupiah($payroll->deduction_amount) }}
                </td>

                <td class="text-right">
                    {{ $rupiah($payroll->sanction_amount) }}
                </td>

                <td class="text-right">
                    {{ $rupiah($payroll->net_amount) }}
                </td>

                <td class="text-right">
                    {{ $rupiah($payroll->advance_amount) }}
                </td>

                <td class="text-right">
                    {{ $rupiah($sisaGaji) }}
                </td>
            </tr>

        @empty

            <tr>
                <td colspan="10" class="text-center">
                    Tidak ada data payroll pada periode ini.
                </td>
            </tr>

        @endforelse
    </tbody>
</table>


{{-- RINGKASAN --}}
<div class="section-title">
    B. RINGKASAN KEUANGAN UNIT
</div>

<table class="summary">

    <tr>
        <td class="summary-label">
            Jumlah Karyawan
        </td>

        <td class="text-right">
            {{ number_format($payrolls->count(), 0, ',', '.') }}
            Orang
        </td>
    </tr>

    <tr>
        <td class="summary-label">
            Total Gaji Pokok
        </td>

        <td class="text-right">
            {{ $rupiah($totalGajiPokok) }}
        </td>
    </tr>

    <tr>
        <td class="summary-label">
            Total Pendapatan Tambahan
        </td>

        <td class="text-right">
            {{ $rupiah($totalPendapatanTambahan) }}
        </td>
    </tr>

    <tr>
        <td class="summary-label">
            Total Potongan
        </td>

        <td class="text-right">
            {{ $rupiah($totalPotongan) }}
        </td>
    </tr>

    <tr>
        <td class="summary-label">
            Total Sanksi
        </td>

        <td class="text-right">
            {{ $rupiah($totalSanksi) }}
        </td>
    </tr>

    <tr>
        <td class="final-total">
            TOTAL GAJI BERSIH
        </td>

        <td class="final-total text-right">
            {{ $rupiah($totalGajiBersih) }}
        </td>
    </tr>

    <tr>
        <td class="summary-label">
            Total Gaji Sudah Diambil
        </td>

        <td class="text-right">
            {{ $rupiah($totalSudahDiambil) }}
        </td>
    </tr>

    <tr>
        <td class="final-total">
            TOTAL SISA GAJI
        </td>

        <td class="final-total text-right">
            {{ $rupiah($totalSisaGaji) }}
        </td>
    </tr>

</table>


<div class="footer">
    SpotPhoto Payroll Management System |
    Dokumen laporan internal |
    {{ now()->format('d/m/Y H:i') }}
</div>

</body>
</html>
