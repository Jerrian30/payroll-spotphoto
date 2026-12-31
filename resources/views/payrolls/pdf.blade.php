
@php
    $employee = $payroll->employee;

    $basic = $payroll->weekday_total + $payroll->weekend_total;

    $earnings = $payroll->items->where('type', 'earning');
    $deductions = $payroll->items->where('type', 'deduction');
    $sanctions = $payroll->items->where('type', 'sanction');

    $advanceAmount = (int) ($payroll->advance_amount ?? 0);
    $remainingSalary = (int) $payroll->net_amount - $advanceAmount;

    $formatRupiah = fn ($amount) => 'Rp ' . number_format($amount, 0, ',', '.');

    $period = \Carbon\Carbon::create(
        $payroll->period_year,
        $payroll->period_month,
        1
    )->translatedFormat('F Y');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Slip Gaji {{ $employee->name ?? '' }}</title>

<style>

@page {
    size: A4 portrait;
    margin: 22px 30px;
}

body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 8px;
    color: #292326;
    line-height: 1.25;
    margin: 0;
}

.header {
    border-bottom: 2px solid #D987A2;
    padding-bottom: 8px;
    margin-bottom: 10px;
}

.brand {
    font-size: 20px;
    font-weight: bold;
    color: #242124;
    letter-spacing: 2px;
}

.subtitle {
    font-size: 8px;
    color: #8B777D;
}

.document-title {
    text-align: right;
    font-size: 16px;
    font-weight: bold;
    color: #242124;
}

.period {
    text-align: right;
    color: #8B777D;
    font-size: 8px;
}

.section-title {
    background: #242124;
    color: #FFFFFF;
    padding: 5px 8px;
    font-size: 8px;
    font-weight: bold;
    margin-top: 9px;
    margin-bottom: 4px;
}

.employee-table,
.detail-table,
.summary-table {
    width: 100%;
    border-collapse: collapse;
}

.employee-table td {
    padding: 3px 5px;
    vertical-align: top;
}

.employee-label {
    width: 85px;
    color: #8B777D;
}

.detail-table {
    page-break-inside: auto;
}

.detail-table tr {
    page-break-inside: avoid;
    page-break-after: auto;
}

.detail-table th {
    background: #F5EBDD;
    color: #292326;
    padding: 5px;
    text-align: left;
    border: 1px solid #E8D8D4;
}

.detail-table td {
    padding: 4px 5px;
    border: 1px solid #E8D8D4;
}

.right {
    text-align: right !important;
}

.center {
    text-align: center !important;
}

.total-row {
    background: #F5EBDD;
    font-weight: bold;
}

.summary-table td {
    padding: 4px 7px;
    border-bottom: 1px solid #E8D8D4;
}

.net-box {
    margin-top: 9px;
    padding: 9px 12px;
    background: #D987A2;
    color: #FFFFFF;
}

.net-label {
    font-size: 8px;
    color: #FFF5F5;
}

.net-amount {
    font-size: 19px;
    font-weight: bold;
    margin-top: 3px;
}

.payment-summary {
    width: 100%;
    border-collapse: collapse;
    margin-top: 5px;
}

.payment-summary td {
    padding: 6px 8px;
    border: 1px solid #E8D8D4;
}

.payment-summary .remaining-row {
    background: #F8E5E9;
    color: #793E54;
    font-weight: bold;
}

.note {
    color: #8B777D;
    font-size: 8px;
}

.signature {
    margin-top: 20px;
    width: 100%;
}

.signature td {
    width: 50%;
    text-align: center;
    vertical-align: top;
}

.signature-space {
    height: 35px;
}

.footer {
    position: fixed;
    bottom: -10px;
    left: 0;
    right: 0;
    text-align: center;
    font-size: 7px;
    color: #A58D93;
    border-top: 1px solid #E8D8D4;
    padding-top: 4px;
}

.earning {
    color: #B65D7A;
}

.deduction {
    color: #292326;
}

.sanction {
    color: #D987A2;
}

</style>

</head>

<body>

    {{-- HEADER --}}
    <table width="100%" class="header">
        <tr>
            <td width="50%" style="vertical-align: middle;">
                <img
                    src="{{ public_path('images/logofix.PNG') }}"
                    alt="SpotPhoto"
                    style="width: 130px; height: auto; object-fit: contain;"
                >
            </td>

            <td width="50%">
                <div class="document-title">
                    SLIP GAJI
                </div>

                <div class="period">
                    Periode {{ $period }}
                </div>
            </td>
        </tr>
    </table>

    {{-- INFORMASI KARYAWAN --}}
    <div class="section-title">
        INFORMASI KARYAWAN
    </div>

    <table class="employee-table">
        <tr>
            <td class="employee-label">Nama Karyawan</td>
            <td>: <strong>{{ $employee->name ?? '-' }}</strong></td>

            <td class="employee-label">Periode</td>
            <td>: {{ $period }}</td>
        </tr>

        <tr>
            <td class="employee-label">Unit Bisnis</td>
            <td>: {{ $employee->businessUnit->name ?? '-' }}</td>

            <td class="employee-label">Jabatan</td>
            <td>: {{ $employee->position->name ?? '-' }}</td>
        </tr>
    </table>

    {{-- GAJI POKOK --}}
    <div class="section-title">
        RINCIAN GAJI POKOK
    </div>

    <table class="detail-table">
        <thead>
            <tr>
                <th>Keterangan</th>
                <th class="center">Total Hari</th>
                <th class="center">Hari Libur</th>
                <th class="center">Dibayar</th>
                <th class="right">Tarif/Hari</th>
                <th class="right">Total</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>Weekday</td>
                <td class="center">{{ $payroll->weekday_total_days }}</td>
                <td class="center">{{ $payroll->weekday_holidays }}</td>
                <td class="center">{{ $payroll->weekday_paid_days }}</td>
                <td class="right">{{ $formatRupiah($payroll->weekday_rate) }}</td>
                <td class="right">{{ $formatRupiah($payroll->weekday_total) }}</td>
            </tr>

            <tr>
                <td>Weekend</td>
                <td class="center">{{ $payroll->weekend_total_days }}</td>
                <td class="center">{{ $payroll->weekend_holidays }}</td>
                <td class="center">{{ $payroll->weekend_paid_days }}</td>
                <td class="right">{{ $formatRupiah($payroll->weekend_rate) }}</td>
                <td class="right">{{ $formatRupiah($payroll->weekend_total) }}</td>
            </tr>

            <tr class="total-row">
                <td colspan="5">TOTAL GAJI POKOK</td>
                <td class="right">{{ $formatRupiah($basic) }}</td>
            </tr>
        </tbody>
    </table>

    {{-- PENDAPATAN --}}
    <div class="section-title">
        PENDAPATAN TAMBAHAN
    </div>

    <table class="detail-table">
        <thead>
            <tr>
                <th>Keterangan</th>
                <th class="right">Nominal</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($earnings as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td class="right earning">
                        {{ $formatRupiah($item->amount) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" class="center">Tidak ada pendapatan tambahan</td>
                </tr>
            @endforelse

            <tr class="total-row">
                <td>TOTAL PENDAPATAN TAMBAHAN</td>
                <td class="right">
                    {{ $formatRupiah($earnings->sum('amount')) }}
                </td>
            </tr>
        </tbody>
    </table>

    {{-- POTONGAN --}}
    <div class="section-title">
        POTONGAN
    </div>

    <table class="detail-table">
        <thead>
            <tr>
                <th>Keterangan</th>
                <th class="right">Nominal</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($deductions as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td class="right deduction">
                        {{ $formatRupiah($item->amount) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" class="center">Tidak ada potongan</td>
                </tr>
            @endforelse

            <tr class="total-row">
                <td>TOTAL POTONGAN</td>
                <td class="right">
                    {{ $formatRupiah($payroll->deduction_amount) }}
                </td>
            </tr>
        </tbody>
    </table>

    {{-- SANKSI --}}
    <div class="section-title">
        SANKSI
    </div>

    <table class="detail-table">
        <thead>
            <tr>
                <th>Keterangan</th>
                <th class="right">Nominal</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($sanctions as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td class="right sanction">
                        {{ $formatRupiah($item->amount) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" class="center">Tidak ada sanksi</td>
                </tr>
            @endforelse

            <tr class="total-row">
                <td>TOTAL SANKSI</td>
                <td class="right">
                    {{ $formatRupiah($payroll->sanction_amount) }}
                </td>
            </tr>
        </tbody>
    </table>

    {{-- RINGKASAN --}}
    <div class="section-title">
        RINGKASAN PENGGAJIAN
    </div>

    <table class="summary-table">
        <tr>
            <td>Gaji Pokok</td>
            <td class="right">{{ $formatRupiah($basic) }}</td>
        </tr>

        <tr>
            <td>Pendapatan Tambahan</td>
            <td class="right earning">
                {{ $formatRupiah($earnings->sum('amount')) }}
            </td>
        </tr>

        <tr>
            <td><strong>Pendapatan Kotor</strong></td>
            <td class="right">
                <strong>{{ $formatRupiah($payroll->gross_amount) }}</strong>
            </td>
        </tr>

        <tr>
            <td>Potongan</td>
            <td class="right deduction">
                {{ $formatRupiah($payroll->deduction_amount) }}
            </td>
        </tr>

        <tr>
            <td>Sanksi</td>
            <td class="right sanction">
                {{ $formatRupiah($payroll->sanction_amount) }}
            </td>
        </tr>
    </table>

    <div class="net-box">
        <div class="net-label">TOTAL GAJI BERSIH / TAKE HOME PAY</div>

        <div class="net-amount">
            {{ $formatRupiah($payroll->net_amount) }}
        </div>
    </div>

    <table class="payment-summary">
        <tr>
            <td>Gaji Sudah Diambil</td>
            <td class="right deduction">
                {{ $formatRupiah($advanceAmount) }}
            </td>
        </tr>

        <tr class="remaining-row">
            <td>Sisa Gaji yang Harus Dibayarkan</td>
            <td class="right">
                {{ $formatRupiah($remainingSalary) }}
            </td>
        </tr>
    </table>

    {{-- TANDA TANGAN --}}
    <table class="signature">
        <tr>
            <td>
            </td>

           <td>
                Manager SpotPhoto
                <div class="signature-space">
                    <img src="{{ public_path('images/ttd-manajemen.png') }}"
                        style="width: 30px; height: auto;">
                </div>
                <br>
                <strong>Jerrian</strong>
            </td>
        </tr>
    </table>

    <div class="footer">
        Dokumen ini merupakan slip gaji resmi internal SpotPhoto.
    </div>

</body>
</html>
