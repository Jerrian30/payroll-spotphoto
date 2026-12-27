
@extends('layouts.app')

@section('title', 'Laporan Payroll')
@section('page-heading', 'Pusat Laporan')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-white">
            Pusat Laporan
        </h1>

        <p class="text-sm text-slate-400 mt-1">
            Kelola dan unduh laporan penggajian SpotPhoto.
        </p>
    </div>

    {{-- Filter Periode --}}
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">

        <h2 class="text-white font-semibold mb-5">
            Filter Laporan
        </h2>

        <form method="GET"
              action="{{ route('reports.index') }}"
              class="grid grid-cols-1 md:grid-cols-3 gap-5">

            {{-- Bulan --}}
            <div>
                <label class="block text-sm text-slate-400 mb-2">
                    Bulan
                </label>

                <select name="month"
                        class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white">

                    @foreach([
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
                        12 => 'Desember'
                    ] as $number => $name)

                        <option value="{{ $number }}"
                            {{ request('month', now()->month) == $number ? 'selected' : '' }}>
                            {{ $name }}
                        </option>

                    @endforeach

                </select>
            </div>

            {{-- Tahun --}}
            <div>
                <label class="block text-sm text-slate-400 mb-2">
                    Tahun
                </label>

                <input type="number"
                       name="year"
                       value="{{ request('year', now()->year) }}"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white">
            </div>

            {{-- Unit Bisnis --}}
            <div>
                <label class="block text-sm text-slate-400 mb-2">
                    Unit Bisnis
                </label>

                <select name="unit"
                        class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white">

                    <option value="">Semua Unit Bisnis</option>

                    @foreach($businessUnits as $unit)

                        <option value="{{ $unit->id }}"
                            {{ request('unit') == $unit->id ? 'selected' : '' }}>
                            {{ $unit->name }}
                        </option>

                    @endforeach

                </select>
            </div>

            {{-- Tombol Filter --}}
            <div class="md:col-span-3 flex justify-end">

                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-3 rounded-lg font-semibold transition">

                    <i data-lucide="filter"
                       class="w-4 h-4 inline mr-2"></i>

                    Terapkan Filter

                </button>

            </div>

        </form>

    </div>


    {{-- Pilihan Laporan --}}

{{-- Ringkasan Payroll --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

    {{-- Jumlah Karyawan --}}
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-400">Jumlah Slip Payroll</p>
            <i data-lucide="users" class="w-5 h-5 text-blue-400"></i>
        </div>
        <h3 class="text-2xl font-bold text-white mt-3">
            {{ number_format($totalKaryawan, 0, ',', '.') }}
        </h3>
        <p class="text-xs text-slate-500 mt-1">Slip pada periode terpilih</p>
    </div>

    {{-- Gaji Bersih --}}
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-400">Total Gaji Bersih</p>
            <i data-lucide="wallet" class="w-5 h-5 text-emerald-400"></i>
        </div>
        <h3 class="text-2xl font-bold text-white mt-3">
            Rp {{ number_format($totalGajiBersih, 0, ',', '.') }}
        </h3>
        <p class="text-xs text-slate-500 mt-1">Total hak gaji karyawan</p>
    </div>

    {{-- Sudah Diambil --}}
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-400">Gaji Sudah Diambil</p>
            <i data-lucide="hand-coins" class="w-5 h-5 text-amber-400"></i>
        </div>
        <h3 class="text-2xl font-bold text-white mt-3">
            Rp {{ number_format($totalSudahDiambil, 0, ',', '.') }}
        </h3>
        <p class="text-xs text-slate-500 mt-1">Akumulasi pembayaran awal</p>
    </div>

    {{-- Sisa Gaji --}}
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-400">Sisa Gaji Dibayarkan</p>
            <i data-lucide="banknote" class="w-5 h-5 text-cyan-400"></i>
        </div>
        <h3 class="text-2xl font-bold text-white mt-3">
            Rp {{ number_format($totalSisaGaji, 0, ',', '.') }}
        </h3>
        <p class="text-xs text-slate-500 mt-1">Gaji bersih dikurangi yang sudah diambil</p>
    </div>

    {{-- Potongan --}}
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-400">Total Potongan</p>
            <i data-lucide="minus-circle" class="w-5 h-5 text-rose-400"></i>
        </div>
        <h3 class="text-2xl font-bold text-white mt-3">
            Rp {{ number_format($totalPotongan, 0, ',', '.') }}
        </h3>
        <p class="text-xs text-slate-500 mt-1">Akumulasi potongan payroll</p>
    </div>

    {{-- Sanksi --}}
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-400">Total Sanksi</p>
            <i data-lucide="alert-circle" class="w-5 h-5 text-orange-400"></i>
        </div>
        <h3 class="text-2xl font-bold text-white mt-3">
            Rp {{ number_format($totalSanksi, 0, ',', '.') }}
        </h3>
        <p class="text-xs text-slate-500 mt-1">Akumulasi sanksi payroll</p>
    </div>

</div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

        {{-- Laporan Per Unit --}}
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 hover:border-blue-500/50 transition">

            <div class="w-12 h-12 rounded-xl bg-blue-500/10 flex items-center justify-center">

                <i data-lucide="building-2"
                   class="w-6 h-6 text-blue-400"></i>

            </div>

            <h3 class="text-lg font-bold text-white mt-5">
                Laporan Gaji Per Unit
            </h3>

            <p class="text-sm text-slate-400 mt-2 leading-relaxed">
                Menampilkan rincian gaji setiap karyawan berdasarkan unit bisnis, termasuk subtotal dan total gaji.
            </p>

            
<form method="GET" action="{{ route('reports.unit-pdf') }}" class="mt-6">

    <input type="hidden"
           name="month"
           value="{{ request('month', now()->month) }}">

    <input type="hidden"
           name="year"
           value="{{ request('year', now()->year) }}">

    <input type="hidden"
           name="unit"
           value="{{ request('unit') }}">

    <button type="submit"
            {{ request('unit') ? '' : 'disabled' }}
            class="w-full px-4 py-3 rounded-lg font-semibold transition
            {{ request('unit')
                ? 'bg-blue-600 hover:bg-blue-500 text-white'
                : 'bg-slate-800 text-slate-500 cursor-not-allowed' }}">

        <i data-lucide="download"
           class="w-4 h-4 inline mr-2"></i>

        Download PDF

    </button>

    @if(!request('unit'))
        <p class="text-xs text-amber-400 mt-2">
            Pilih satu unit bisnis terlebih dahulu.
        </p>
    @endif

</form>


        </div>


        {{-- Gabungan Slip --}}
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 hover:border-amber-500/50 transition">

            <div class="w-12 h-12 rounded-xl bg-amber-500/10 flex items-center justify-center">

                <i data-lucide="files"
                   class="w-6 h-6 text-amber-400"></i>

            </div>

            <h3 class="text-lg font-bold text-white mt-5">
                Gabungan Slip Gaji
            </h3>

            <p class="text-sm text-slate-400 mt-2 leading-relaxed">
                Menggabungkan seluruh slip gaji karyawan dalam satu file PDF dengan halaman terpisah.
            </p>


<form method="GET"
      action="{{ route('reports.slips-pdf') }}"
      class="mt-6">

    <input type="hidden"
           name="month"
           value="{{ request('month', now()->month) }}">

    <input type="hidden"
           name="year"
           value="{{ request('year', now()->year) }}">

    <input type="hidden"
           name="unit"
           value="{{ request('unit') }}">

    <button type="submit"
            class="w-full bg-amber-600 hover:bg-amber-500 text-white px-4 py-3 rounded-lg font-semibold transition">

        <i data-lucide="download"
           class="w-4 h-4 inline mr-2"></i>

        Download Gabungan Slip

    </button>

</form>


        </div>


        {{-- Laporan Keseluruhan --}}
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 hover:border-emerald-500/50 transition">

            <div class="w-12 h-12 rounded-xl bg-emerald-500/10 flex items-center justify-center">

                <i data-lucide="chart-no-axes-combined"
                   class="w-6 h-6 text-emerald-400"></i>

            </div>

            <h3 class="text-lg font-bold text-white mt-5">
                Laporan Gaji Keseluruhan
            </h3>

            <p class="text-sm text-slate-400 mt-2 leading-relaxed">
                Menampilkan rekap seluruh unit bisnis, rincian karyawan, subtotal per unit, dan total keseluruhan.
            </p>


<form method="GET"
      action="{{ route('reports.overall-pdf') }}"
      class="mt-6">

    <input type="hidden"
           name="month"
           value="{{ request('month', now()->month) }}">

    <input type="hidden"
           name="year"
           value="{{ request('year', now()->year) }}">

    <input type="hidden"
           name="unit"
           value="{{ request('unit') }}">

    <button type="submit"
            class="w-full bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-3 rounded-lg font-semibold transition">

        <i data-lucide="download"
           class="w-4 h-4 inline mr-2"></i>

        Download Laporan

    </button>

</form>


        </div>

    </div>

</div>

@endsection
