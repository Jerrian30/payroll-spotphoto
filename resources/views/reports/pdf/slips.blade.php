
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

<style>

@page {
    size: A4 portrait;
    margin: 18px 25px;
}

body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 8px;
    color: #1e293b;
    line-height: 1.2;
}

.page {
    width: 100%;
}

.page-break {
    page-break-after: always;
}

.header {
    width: 100%;
    border-bottom: 2px solid #7f1d1d;
    padding-bottom: 7px;
    margin-bottom: 9px;
}

.brand {
    font-size: 20px;
    font-weight: bold;
    color: #7f1d1d;
}

.brand-subtitle {
    font-size: 7px;
    color: #64748b;
    margin-top: 2px;
}

.slip-title {
    font-size: 15px;
    font-weight: bold;
    color: #1e293b;
    text-align: right;
}

.period {
    font-size: 8px;
    color: #64748b;
    text-align: right;
    margin-top: 3px;
}

.section-title {
    background: #1e293b;
    color: white;
    padding: 5px 7px;
    font-size: 8px;
    font-weight: bold;
    margin-top: 9px;
    margin-bottom: 5px;
}

.employee-info {
    width: 100%;
    border-collapse: collapse;
}

.employee-info td {
    padding: 4px;
    border-bottom: 1px solid #e2e8f0;
}

.label {
    color: #64748b;
    width: 20%;
}

.value {
    font-weight: bold;
    width: 30%;
}

table.detail {
    width: 100%;
    border-collapse: collapse;
}

.detail th {
    background: #f1f5f9;
    padding: 5px 4px;
    text-align: left;
    border: 1px solid #cbd5e1;
    font-size: 7px;
}

.detail td {
    padding: 5px 4px;
    border: 1px solid #e2e8f0;
    font-size: 7px;
}

.right {
    text-align: right;
}

.center {
    text-align: center;
}

.total-row {
    background: #f1f5f9;
    font-weight: bold;
}

.summary {
    width: 100%;
    border-collapse: collapse;
    margin-top: 8px;
}

.summary td {
    padding: 5px 7px;
    border-bottom: 1px solid #e2e8f0;
}

.summary .amount {
    text-align: right;
    font-weight: bold;
}

.net-box {
    background: #7f1d1d;
    color: white;
    padding: 9px;
    margin-top: 9px;
}

.net-label {
    font-size: 8px;
}

.net-value {
    font-size: 16px;
    font-weight: bold;
    margin-top: 4px;
}

.remaining-box {
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
    padding: 8px;
    margin-top: 7px;
}

.remaining-value {
    font-size: 12px;
    font-weight: bold;
    color: #7f1d1d;
    margin-top: 3px;
}

.footer {
    border-top: 1px solid #e2e8f0;
    margin-top: 12px;
    padding-top: 5px;
    font-size: 7px;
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
@endphp

@forelse($payrolls as $payroll)

    @php
        $employee = $payroll->employee;

        $gajiPokok =
            $payroll->weekday_total +
            $payroll->weekend_total;

        $pendapatan = $payroll->items
            ->where('type', 'earning');

        $potonganItems = $payroll->items
            ->where('type', 'deduction');

        $sanksiItems = $payroll->items
            ->where('type', 'sanction');

        $sudahDiambil = (int) ($payroll->advance_amount ?? 0);

        $sisaGaji = max(
            0,
            (int) $payroll->net_amount - $sudahDiambil
        );
    @endphp

    <div class="page {{ !$loop->last ? 'page-break' : '' }}">

        {{-- HEADER --}}
        <table class="header">
            <tr>
                <td style="border:none;">
                    <div class="brand">SPOTPHOTO</div>
                    <div class="brand-subtitle">
                        PAYROLL MANAGEMENT SYSTEM
                    </div>
                </td>

                <td style="border:none;">
                    <div class="slip-title">SLIP GAJI</div>

                    <div class="period">
                        {{ $months[$payroll->period_month] ?? '-' }}
                        {{ $payroll->period_year }}
                    </div>
                </td>
            </tr>
        </table>


        {{-- INFORMASI KARYAWAN --}}
        <div class="section-title">
            A. INFORMASI KARYAWAN
        </div>

        <table class="employee-info">
            <tr>
                <td class="label">Nama Karyawan</td>
                <td class="value">
                    {{ $employee->name ?? '-' }}
                </td>

                <td class="label">Unit Bisnis</td>
                <td class="value">
                    {{ $employee->businessUnit->name ?? '-' }}
                </td>
            </tr>

            <tr>
                <td class="label">Jabatan</td>
                <td class="value">
                    {{ $employee->position->name ?? '-' }}
                </td>

                <td class="label">Periode</td>
                <td class="value">
                    {{ $months[$payroll->period_month] ?? '-' }}
                    {{ $payroll->period_year }}
                </td>
            </tr>
        </table>


        {{-- GAJI POKOK --}}
        <div class="section-title">
            B. RINCIAN GAJI POKOK
        </div>

        <table class="detail">
            <thead>
                <tr>
                    <th>Keterangan</th>
                    <th class="center">Total Hari</th>
                    <th class="center">Hari Libur</th>
                    <th class="center">Hari Dibayar</th>
                    <th class="right">Tarif/Hari</th>
                    <th class="right">Total</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>Weekday</td>
                    <td class="center">
                        {{ $payroll->weekday_total_days }}
                    </td>
                    <td class="center">
                        {{ $payroll->weekday_holidays }}
                    </td>
                    <td class="center">
                        {{ $payroll->weekday_paid_days }}
                    </td>
                    <td class="right">
                        {{ $rupiah($payroll->weekday_rate) }}
                    </td>
                    <td class="right">
                        {{ $rupiah($payroll->weekday_total) }}
                    </td>
                </tr>

                <tr>
                    <td>Weekend</td>
                    <td class="center">
                        {{ $payroll->weekend_total_days }}
                    </td>
                    <td class="center">
                        {{ $payroll->weekend_holidays }}
                    </td>
                    <td class="center">
                        {{ $payroll->weekend_paid_days }}
                    </td>
                    <td class="right">
                        {{ $rupiah($payroll->weekend_rate) }}
                    </td>
                    <td class="right">
                        {{ $rupiah($payroll->weekend_total) }}
                    </td>
                </tr>

                <tr class="total-row">
                    <td colspan="5">TOTAL GAJI POKOK</td>
                    <td class="right">
                        {{ $rupiah($gajiPokok) }}
                    </td>
                </tr>
            </tbody>
        </table>


        {{-- PENDAPATAN --}}
        <div class="section-title">
            C. PENDAPATAN TAMBAHAN
        </div>

        <table class="detail">
            <thead>
                <tr>
                    <th>Keterangan</th>
                    <th class="right">Nominal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pendapatan as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td class="right">
                            {{ $rupiah($item->amount) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="center">
                            Tidak ada pendapatan tambahan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>


        {{-- POTONGAN DAN SANKSI --}}
        <div class="section-title">
            D. POTONGAN DAN SANKSI
        </div>

        <table class="detail">
            <thead>
                <tr>
                    <th>Jenis</th>
                    <th>Keterangan</th>
                    <th class="right">Nominal</th>
                </tr>
            </thead>

            <tbody>
                @foreach($potonganItems as $item)
                    <tr>
                        <td>Potongan</td>
                        <td>{{ $item->name }}</td>
                        <td class="right">
                            {{ $rupiah($item->amount) }}
                        </td>
                    </tr>
                @endforeach

                @foreach($sanksiItems as $item)
                    <tr>
                        <td>Sanksi</td>
                        <td>{{ $item->name }}</td>
                        <td class="right">
                            {{ $rupiah($item->amount) }}
                        </td>
                    </tr>
                @endforeach

                @if($potonganItems->isEmpty() && $sanksiItems->isEmpty())
                    <tr>
                        <td colspan="3" class="center">
                            Tidak ada potongan atau sanksi.
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>


        {{-- RINGKASAN GAJI --}}
        <div class="section-title">
            E. RINGKASAN PEMBAYARAN
        </div>

        <table class="summary">
            <tr>
                <td>Gaji Pokok</td>
                <td class="amount">
                    {{ $rupiah($gajiPokok) }}
                </td>
            </tr>

            <tr>
                <td>Pendapatan Tambahan</td>
                <td class="amount">
                    {{ $rupiah($pendapatan->sum('amount')) }}
                </td>
            </tr>

            <tr>
                <td>Gaji Kotor</td>
                <td class="amount">
                    {{ $rupiah($payroll->gross_amount) }}
                </td>
            </tr>

            <tr>
                <td>Total Potongan</td>
                <td class="amount">
                    {{ $rupiah($payroll->deduction_amount) }}
                </td>
            </tr>

            <tr>
                <td>Total Sanksi</td>
                <td class="amount">
                    {{ $rupiah($payroll->sanction_amount) }}
                </td>
            </tr>
        </table>


        {{-- GAJI BERSIH --}}
        <div class="net-box">
            <div class="net-label">
                TOTAL GAJI BERSIH
            </div>

            <div class="net-value">
                {{ $rupiah($payroll->net_amount) }}
            </div>
        </div>


        {{-- SUDAH DIAMBIL DAN SISA --}}
        <div class="remaining-box">
            <table width="100%">
                <tr>
                    <td style="border:none;">
                        <strong>Gaji Sudah Diambil</strong>
                        <div style="margin-top:6px;">
                            {{ $rupiah($sudahDiambil) }}
                        </div>
                    </td>

                    <td style="border:none; text-align:right;">
                        <strong>Sisa Gaji Dibayarkan</strong>
                        <div class="remaining-value">
                            {{ $rupiah($sisaGaji) }}
                        </div>
                    </td>
                </tr>
            </table>
        </div>


        <div class="footer">
            SpotPhoto Payroll Management System
            <br>
            Dokumen internal — {{ now()->format('d/m/Y') }}
        </div>

    </div>

@empty

    <p>Tidak ada data payroll pada periode yang dipilih.</p>

@endforelse

</body>
</html>
