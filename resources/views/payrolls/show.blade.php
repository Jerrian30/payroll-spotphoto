
@extends('layouts.app')

@section('content')

@php
    $employee = $payroll->employee;

    $basic = $payroll->weekday_total + $payroll->weekend_total;

    $earnings = $payroll->items->where('type', 'earning');
    $deductions = $payroll->items->where('type', 'deduction');
    $sanctions = $payroll->items->where('type', 'sanction');

    $formatRupiah = fn ($amount) => 'Rp ' . number_format($amount, 0, ',', '.');

    $period = \Carbon\Carbon::create(
        $payroll->period_year,
        $payroll->period_month,
        1
    )->translatedFormat('F Y');
@endphp

<div class="max-w-7xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-white">
                Detail Slip Gaji
            </h1>

            <p class="text-sm text-slate-400 mt-1">
                Periode {{ $period }}
            </p>
        </div>

        <div class="flex flex-wrap gap-2">

            <a href="{{ route('payrolls.index') }}"
               class="px-4 py-2 rounded-lg bg-slate-700 text-white hover:bg-slate-600">
                Kembali
            </a>

            <a href="{{ route('payrolls.edit', $payroll->id) }}"
               class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-500">
                Edit Slip
            </a>

        </div>

    </div>

    {{-- INFORMASI KARYAWAN --}}
    <section class="bg-slate-800 border border-slate-700 rounded-2xl p-6">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

            <div>
                <p class="text-sm text-slate-400 mb-2">
                    Nama Karyawan
                </p>

                <h2 class="text-2xl font-bold text-white">
                    {{ $employee->name ?? 'Karyawan tidak ditemukan' }}
                </h2>

                <p class="text-sm text-slate-400 mt-2">
                    {{ $employee->position->name ?? '-' }}
                    ·
                    {{ $employee->businessUnit->name ?? '-' }}
                </p>
            </div>

            <div class="md:text-right">

                <p class="text-sm text-slate-400">
                    Periode Penggajian
                </p>

                <p class="text-xl font-semibold text-white mt-1">
                    {{ $period }}
                </p>

                <div class="mt-2">
                    @if ($payroll->status === 'draft')
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-medium bg-amber-500/10 text-amber-400 border border-amber-500/20">
                            Draft
                        </span>
                    @elseif ($payroll->status === 'published')
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                            Published
                        </span>
                    @else
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-medium bg-slate-600/30 text-slate-300 border border-slate-600">
                            {{ ucfirst($payroll->status) }}
                        </span>
                    @endif
                </div>

            </div>

        </div>

    </section>

    {{-- GAJI POKOK --}}
    <section class="bg-slate-800 border border-slate-700 rounded-2xl p-6">

        <h2 class="text-lg font-semibold text-white mb-5">
            Rincian Gaji Pokok
        </h2>

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="text-slate-400 border-b border-slate-700">
                    <tr>
                        <th class="py-3 text-left">Keterangan</th>
                        <th class="py-3 text-center">Total Hari</th>
                        <th class="py-3 text-center">Hari Libur</th>
                        <th class="py-3 text-center">Hari Dibayar</th>
                        <th class="py-3 text-right">Tarif/Hari</th>
                        <th class="py-3 text-right">Total</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-700 text-slate-300">

                    <tr>
                        <td class="py-4 font-medium text-blue-400">
                            Weekday
                        </td>

                        <td class="py-4 text-center">
                            {{ $payroll->weekday_total_days }}
                        </td>

                        <td class="py-4 text-center">
                            {{ $payroll->weekday_holidays }}
                        </td>

                        <td class="py-4 text-center">
                            {{ $payroll->weekday_paid_days }}
                        </td>

                        <td class="py-4 text-right whitespace-nowrap">
                            {{ $formatRupiah($payroll->weekday_rate) }}
                        </td>

                        <td class="py-4 text-right font-semibold whitespace-nowrap">
                            {{ $formatRupiah($payroll->weekday_total) }}
                        </td>
                    </tr>

                    <tr>
                        <td class="py-4 font-medium text-emerald-400">
                            Weekend
                        </td>

                        <td class="py-4 text-center">
                            {{ $payroll->weekend_total_days }}
                        </td>

                        <td class="py-4 text-center">
                            {{ $payroll->weekend_holidays }}
                        </td>

                        <td class="py-4 text-center">
                            {{ $payroll->weekend_paid_days }}
                        </td>

                        <td class="py-4 text-right whitespace-nowrap">
                            {{ $formatRupiah($payroll->weekend_rate) }}
                        </td>

                        <td class="py-4 text-right font-semibold whitespace-nowrap">
                            {{ $formatRupiah($payroll->weekend_total) }}
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        <div class="mt-5 flex justify-between items-center bg-slate-900 rounded-xl p-4">
            <span class="text-slate-300 font-medium">
                Total Gaji Pokok
            </span>

            <strong class="text-xl text-white">
                {{ $formatRupiah($basic) }}
            </strong>
        </div>

    </section>

    {{-- PENDAPATAN TAMBAHAN --}}
    <section class="bg-slate-800 border border-slate-700 rounded-2xl p-6">

        <h2 class="text-lg font-semibold text-emerald-400 mb-5">
            Pendapatan Tambahan
        </h2>

        @if ($earnings->isNotEmpty())

            <div class="space-y-3">

                @foreach ($earnings as $item)
                    <div class="flex justify-between gap-4 border-b border-slate-700 pb-3">

                        <div>
                            <p class="text-white">
                                {{ $item->name }}
                            </p>

                            @if ($item->notes)
                                <p class="text-xs text-slate-400 mt-1">
                                    {{ $item->notes }}
                                </p>
                            @endif
                        </div>

                        <span class="text-emerald-400 font-medium whitespace-nowrap">
                            {{ $formatRupiah($item->amount) }}
                        </span>

                    </div>
                @endforeach

            </div>

        @else
            <p class="text-sm text-slate-400">
                Tidak ada pendapatan tambahan.
            </p>
        @endif

        <div class="mt-5 flex justify-between">
            <span class="text-slate-300 font-medium">
                Total Pendapatan Tambahan
            </span>

            <strong class="text-emerald-400">
                {{ $formatRupiah($earnings->sum('amount')) }}
            </strong>
        </div>

    </section>

    {{-- POTONGAN --}}
    <section class="bg-slate-800 border border-slate-700 rounded-2xl p-6">

        <h2 class="text-lg font-semibold text-rose-400 mb-5">
            Potongan
        </h2>

        @if ($deductions->isNotEmpty())

            <div class="space-y-3">

                @foreach ($deductions as $item)
                    <div class="flex justify-between gap-4 border-b border-slate-700 pb-3">

                        <div>
                            <p class="text-white">
                                {{ $item->name }}
                            </p>

                            @if ($item->notes)
                                <p class="text-xs text-slate-400 mt-1">
                                    {{ $item->notes }}
                                </p>
                            @endif
                        </div>

                        <span class="text-rose-400 font-medium whitespace-nowrap">
                            {{ $formatRupiah($item->amount) }}
                        </span>

                    </div>
                @endforeach

            </div>

        @else
            <p class="text-sm text-slate-400">
                Tidak ada potongan.
            </p>
        @endif

        <div class="mt-5 flex justify-between">
            <span class="text-slate-300 font-medium">
                Total Potongan
            </span>

            <strong class="text-rose-400">
                {{ $formatRupiah($deductions->sum('amount')) }}
            </strong>
        </div>

    </section>

    {{-- SANKSI --}}
    <section class="bg-slate-800 border border-slate-700 rounded-2xl p-6">

        <h2 class="text-lg font-semibold text-amber-400 mb-5">
            Sanksi
        </h2>

        @if ($sanctions->isNotEmpty())

            <div class="space-y-3">

                @foreach ($sanctions as $item)
                    <div class="flex justify-between gap-4 border-b border-slate-700 pb-3">

                        <div>
                            <p class="text-white">
                                {{ $item->name }}
                            </p>

                            @if ($item->notes)
                                <p class="text-xs text-slate-400 mt-1">
                                    {{ $item->notes }}
                                </p>
                            @endif
                        </div>

                        <span class="text-amber-400 font-medium whitespace-nowrap">
                            {{ $formatRupiah($item->amount) }}
                        </span>

                    </div>
                @endforeach

            </div>

        @else
            <p class="text-sm text-slate-400">
                Tidak ada sanksi.
            </p>
        @endif

        <div class="mt-5 flex justify-between">
            <span class="text-slate-300 font-medium">
                Total Sanksi
            </span>

            <strong class="text-amber-400">
                {{ $formatRupiah($sanctions->sum('amount')) }}
            </strong>
        </div>

    </section>

    {{-- RINGKASAN AKHIR --}}
    <section class="bg-slate-800 border border-slate-700 rounded-2xl p-6">

        <h2 class="text-lg font-semibold text-white mb-5">
            Ringkasan Gaji
        </h2>

        <div class="space-y-4">

            <div class="flex justify-between text-slate-300">
                <span>Gaji Pokok</span>
                <strong>{{ $formatRupiah($basic) }}</strong>
            </div>

            <div class="flex justify-between text-slate-300">
                <span>Pendapatan Tambahan</span>
                <strong>{{ $formatRupiah($earnings->sum('amount')) }}</strong>
            </div>

            <div class="flex justify-between text-white border-t border-slate-700 pt-4">
                <span>Pendapatan Kotor</span>
                <strong>{{ $formatRupiah($payroll->gross_amount) }}</strong>
            </div>

            <div class="flex justify-between text-rose-400">
                <span>Total Potongan</span>
                <strong>{{ $formatRupiah($payroll->deduction_amount) }}</strong>
            </div>

            <div class="flex justify-between text-amber-400">
                <span>Total Sanksi</span>
                <strong>{{ $formatRupiah($payroll->sanction_amount) }}</strong>
            </div>

            <div class="border-t border-slate-600 pt-5">

                <p class="text-sm text-slate-400">
                    TOTAL GAJI BERSIH
                </p>

                <p class="text-3xl font-bold text-emerald-400 mt-2">
                    {{ $formatRupiah($payroll->net_amount) }}
                </p>

            </div>

            <div class="flex justify-between text-amber-300 border-t border-slate-700 pt-4">
                <span>Gaji Sudah Diambil</span>
                <strong>{{ $formatRupiah($payroll->advance_amount ?? 0) }}</strong>
            </div>

            <div class="border-t border-slate-600 pt-5">
                <p class="text-sm text-slate-400">
                    SISA GAJI YANG HARUS DIBAYARKAN
                </p>

                <p class="text-3xl font-bold text-cyan-400 mt-2">
                    {{ $formatRupiah(max(0, $payroll->net_amount - ($payroll->advance_amount ?? 0))) }}
                </p>
            </div>

        </div>

    </section>

    {{-- ACTION --}}
<div class="flex justify-end gap-3">

    <a href="{{ route('payrolls.index') }}"
       class="px-5 py-3 rounded-lg bg-slate-700 text-white hover:bg-slate-600">
        Kembali
    </a>

    <a href="{{ route('payrolls.edit', $payroll->id) }}"
       class="px-5 py-3 rounded-lg bg-blue-600 text-white hover:bg-blue-500">
        Edit Slip
    </a>

    <a href="{{ route('payrolls.pdf', $payroll->id) }}"
       class="px-5 py-3 rounded-lg bg-emerald-600 text-white hover:bg-emerald-500">
        Download PDF
    </a>

</div>

</div>

@endsection
