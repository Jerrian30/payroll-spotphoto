
@extends('layouts.app')

@section('content')

<div class="space-y-6">
    @if (session('success'))
    <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400">
        {{ session('success') }}
    </div>
@endif

@if (session('duplicate_payroll'))
    <div class="p-4 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-400">
        <strong>Payroll Sudah Ada!</strong>
        <p class="text-sm mt-1">{{ session('duplicate_payroll') }}</p>
    </div>
@endif

@if (session('error'))
    <div class="p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400">
        {{ session('error') }}
    </div>
@endif

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">
                Payroll
            </h1>
            <p class="text-sm text-slate-400 mt-1">
                Kelola dan pantau seluruh slip gaji karyawan SpotPhoto.
            </p>
        </div>

        <a href="{{ route('payrolls.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold text-sm transition">
            <span class="text-lg">+</span>
            Buat Slip Gaji
        </a>
    </div>


    {{-- SUMMARY CARDS --}}
    @php
        $totalPayroll = $payrolls->total();

        $totalBasic = $payrolls->sum(function ($item) {
            return $item->weekday_total + $item->weekend_total;
        });

        $totalEarning = $payrolls->sum(function ($item) {
            return $item->items->where('type', 'earning')->sum('amount');
        });

        $totalDeduction = $payrolls->sum('deduction_amount');
        $totalSanction = $payrolls->sum('sanction_amount');
        $totalNet = $payrolls->sum('net_amount');
    @endphp


{{-- FILTER PAYROLL --}}
<div class="bg-slate-800 border border-slate-700 rounded-2xl p-5">

    <div class="mb-4">
        <h2 class="text-lg font-semibold text-white">
            Filter Payroll
        </h2>
        <p class="text-sm text-slate-400 mt-1">
            Pilih periode dan unit bisnis untuk melihat data payroll.
        </p>
    </div>

    <form action="{{ route('payrolls.index') }}"
          method="GET"
          class="grid grid-cols-1 md:grid-cols-4 gap-4">

        {{-- Bulan --}}
        <div>
            <label class="block text-sm text-slate-400 mb-2">
                Bulan
            </label>

            <select name="month"
                    class="w-full rounded-xl bg-slate-900 border border-slate-600 text-white px-4 py-3">

                <option value="">Semua Bulan</option>

                @foreach(range(1, 12) as $month)
                    <option value="{{ $month }}"
                        @selected(request('month') == $month)>
                        {{ \Carbon\Carbon::create()->month($month)->translatedFormat('F') }}
                    </option>
                @endforeach

            </select>
        </div>

        {{-- Tahun --}}
        <div>
            <label class="block text-sm text-slate-400 mb-2">
                Tahun
            </label>

            <select name="year"
                    class="w-full rounded-xl bg-slate-900 border border-slate-600 text-white px-4 py-3">

                <option value="">Semua Tahun</option>

                @foreach(range(now()->year - 2, now()->year + 1) as $year)
                    <option value="{{ $year }}"
                        @selected(request('year') == $year)>
                        {{ $year }}
                    </option>
                @endforeach

            </select>
        </div>

        {{-- Unit Bisnis --}}
        <div>
            <label class="block text-sm text-slate-400 mb-2">
                Unit Bisnis
            </label>

            <select name="business_unit_id"
                    class="w-full rounded-xl bg-slate-900 border border-slate-600 text-white px-4 py-3">

                <option value="">Semua Unit Bisnis</option>

                @foreach($businessUnits as $unit)
                    <option value="{{ $unit->id }}"
                        @selected(request('business_unit_id') == $unit->id)>
                        {{ $unit->name }}
                    </option>
                @endforeach

            </select>
        </div>

        {{-- Tombol --}}
        <div class="flex items-end gap-2">

            <button type="submit"
                    class="flex-1 rounded-xl bg-blue-600 hover:bg-blue-500 px-4 py-3 text-white font-semibold text-sm">
                Terapkan
            </button>

            <a href="{{ route('payrolls.index') }}"
               class="rounded-xl bg-slate-700 hover:bg-slate-600 px-4 py-3 text-white text-sm">
                Reset
            </a>

        </div>

    </form>
</div>


    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        <div class="bg-slate-800 border border-slate-700 rounded-2xl p-5">
            <p class="text-sm text-slate-400">Total Slip Gaji</p>
            <h2 class="text-2xl font-bold text-white mt-2">
                {{ number_format($totalPayroll, 0, ',', '.') }}
            </h2>
            <p class="text-xs text-slate-500 mt-1">Seluruh data payroll</p>
        </div>

        <div class="bg-slate-800 border border-slate-700 rounded-2xl p-5">
            <p class="text-sm text-slate-400">Total Gaji Pokok</p>
            <h2 class="text-2xl font-bold text-white mt-2">
                Rp {{ number_format($totalBasic, 0, ',', '.') }}
            </h2>
            <p class="text-xs text-slate-500 mt-1">Pada halaman ini</p>
        </div>

        <div class="bg-slate-800 border border-slate-700 rounded-2xl p-5">
            <p class="text-sm text-slate-400">Total Pendapatan Tambahan</p>
            <h2 class="text-2xl font-bold text-emerald-400 mt-2">
                Rp {{ number_format($totalEarning, 0, ',', '.') }}
            </h2>
            <p class="text-xs text-slate-500 mt-1">Bonus dan lembur</p>
        </div>

        <div class="bg-slate-800 border border-slate-700 rounded-2xl p-5">
            <p class="text-sm text-slate-400">Total Gaji Bersih</p>
            <h2 class="text-2xl font-bold text-blue-400 mt-2">
                Rp {{ number_format($totalNet, 0, ',', '.') }}
            </h2>
            <p class="text-xs text-slate-500 mt-1">Nilai pada halaman ini</p>
        </div>

    </div>


    {{-- PAYROLL TABLE --}}
    <div class="bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden">

        <div class="p-5 border-b border-slate-700 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="text-lg font-semibold text-white">
                    Daftar Slip Gaji
                </h2>
                <p class="text-sm text-slate-400 mt-1">
                    Riwayat penggajian seluruh karyawan.
                </p>
            </div>

            <span class="text-xs text-slate-400">
                {{ $payrolls->firstItem() ?? 0 }}–{{ $payrolls->lastItem() ?? 0 }}
                dari {{ $payrolls->total() }} data
            </span>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-slate-900/70 text-slate-400 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4">Karyawan</th>
                        <th class="px-5 py-4">Periode</th>
                        <th class="px-5 py-4 text-right">Gaji Pokok</th>
                        <th class="px-5 py-4 text-right">Pendapatan</th>
                        <th class="px-5 py-4 text-right">Potongan</th>
                        <th class="px-5 py-4 text-right">Sanksi</th>
                        <th class="px-5 py-4 text-right">Gaji Bersih</th>
                        <th class="px-5 py-4 text-center">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-700">

                    @forelse ($payrolls as $payroll)

                        @php
                            $basic = $payroll->weekday_total + $payroll->weekend_total;

                            $earning = $payroll->items
                                ->where('type', 'earning')
                                ->sum('amount');
                        @endphp

                        <tr class="hover:bg-slate-700/40 transition">

                            {{-- EMPLOYEE --}}
                            <td class="px-5 py-4">
                                <div class="font-semibold text-white">
                                    {{ $payroll->employee->name ?? 'Karyawan tidak ditemukan' }}
                                </div>

                                <div class="text-xs text-slate-400 mt-1">
                                    {{ $payroll->employee->businessUnit->name ?? '-' }}
                                </div>
                            </td>

                            {{-- PERIOD --}}
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="text-white font-medium">
                                    {{ \Carbon\Carbon::createFromDate(
                                        $payroll->period_year,
                                        $payroll->period_month,
                                        1
                                    )->translatedFormat('F Y') }}
                                </span>
                            </td>

                            {{-- BASIC --}}
                            <td class="px-5 py-4 text-right whitespace-nowrap text-slate-300">
                                Rp {{ number_format($basic, 0, ',', '.') }}
                            </td>

                            {{-- EARNING --}}
                            <td class="px-5 py-4 text-right whitespace-nowrap text-emerald-400">
                                Rp {{ number_format($earning, 0, ',', '.') }}
                            </td>

                            {{-- DEDUCTION --}}
                            <td class="px-5 py-4 text-right whitespace-nowrap text-amber-400">
                                Rp {{ number_format($payroll->deduction_amount, 0, ',', '.') }}
                            </td>

                            {{-- SANCTION --}}
                            <td class="px-5 py-4 text-right whitespace-nowrap text-red-400">
                                Rp {{ number_format($payroll->sanction_amount, 0, ',', '.') }}
                            </td>

                            {{-- NET --}}
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <span class="font-bold text-white">
                                    Rp {{ number_format($payroll->net_amount, 0, ',', '.') }}
                                </span>
                            </td>

                            {{-- STATUS --}}
                            <td class="px-5 py-4 text-center">
                                @if ($payroll->status === 'draft')
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-amber-500/10 text-amber-400 border border-amber-500/20">
                                        Draft
                                    </span>
                                @elseif ($payroll->status === 'published')
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                        Published
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-slate-600/30 text-slate-300 border border-slate-600">
                                        {{ ucfirst($payroll->status) }}
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
    <div class="flex items-center justify-center gap-2">

        <a href="{{ route('payrolls.show', $payroll->id) }}"
           class="px-3 py-2 rounded-lg bg-slate-600 text-white text-xs hover:bg-slate-500">
            Detail
        </a>

        <a href="{{ route('payrolls.edit', $payroll->id) }}"
           class="px-3 py-2 rounded-lg bg-blue-600 text-white text-xs hover:bg-blue-500">
            Edit
        </a>

        <form action="{{ route('payrolls.destroy', $payroll->id) }}"
              method="POST"
              onsubmit="return confirm('Yakin ingin menghapus slip gaji {{ addslashes($payroll->employee->name ?? '') }} periode {{ $payroll->period_month }}/{{ $payroll->period_year }}?')">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="px-3 py-2 rounded-lg bg-rose-600 text-white text-xs hover:bg-rose-500">
                Hapus
            </button>

        </form>

    </div>
</td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="px-5 py-16 text-center">
                                <div class="text-4xl mb-3">📄</div>

                                <h3 class="text-white font-semibold">
                                    Belum Ada Data Payroll
                                </h3>

                                <p class="text-sm text-slate-400 mt-2">
                                    Silakan buat slip gaji pertama untuk karyawan.
                                </p>

                                <a href="{{ route('payrolls.create') }}"
                                   class="inline-block mt-5 px-5 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold">
                                    Buat Slip Gaji
                                </a>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if ($payrolls->hasPages())
            <div class="p-5 border-t border-slate-700">
                {{ $payrolls->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
