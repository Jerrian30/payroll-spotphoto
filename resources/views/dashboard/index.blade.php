
@extends('layouts.app')

@section('title', 'Dashboard - SpotPhoto Payroll')
@section('page-heading', 'Dashboard Overview')

@section('content')

@php
    $monthNames = [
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

    $formatRupiah = fn ($amount) =>
        'Rp ' . number_format($amount ?? 0, 0, ',', '.');

    // Total uang muka dan sisa gaji dihitung dari data payroll sesuai filter dashboard.
    $totalSudahDiambil = $payrolls->sum(fn ($payroll) => (int) ($payroll->advance_amount ?? 0));
    $totalSisaGaji = $payrolls->sum(fn ($payroll) =>
        max(0, (int) $payroll->net_amount - (int) ($payroll->advance_amount ?? 0))
    );
@endphp

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

        <div>
            <h1 class="text-2xl font-bold text-white">
                Dashboard Payroll
            </h1>

            <p class="text-sm text-slate-400 mt-2">
                Ringkasan dan monitoring penggajian karyawan SpotPhoto.
            </p>
        </div>

        {{-- FILTER --}}

        <form method="GET"
            action="{{ route('dashboard') }}"
            class="flex flex-wrap items-center gap-3">

            {{-- FILTER UNIT --}}
            <select name="unit"
                class="bg-slate-800 text-white border border-slate-700 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500">

                <option value="all">Semua Unit Bisnis</option>

                @foreach ($businessUnits as $unit)
                    <option value="{{ $unit->id }}"
                        {{ (string) $unitId === (string) $unit->id ? 'selected' : '' }}>
                        {{ $unit->name }}
                    </option>
                @endforeach

            </select>

            {{-- FILTER BULAN --}}
            <select name="month"
                class="bg-slate-800 text-white border border-slate-700 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500">

                <option value="all" {{ $month === 'all' ? 'selected' : '' }}>
                    Semua Bulan
                </option>

                @foreach (range(1, 12) as $m)
                    <option value="{{ $m }}"
                        {{ (string) $month === (string) $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                    </option>
                @endforeach

            </select>

            {{-- FILTER TAHUN --}}
            <input
                type="number"
                name="year"
                value="{{ $year }}"
                min="2020"
                max="2100"
                class="w-28 bg-slate-800 text-white border border-slate-700 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500"
            >

            <button type="submit"
                class="bg-blue-600 hover:bg-blue-500 text-white px-5 py-3 rounded-lg text-sm font-semibold transition">
                Terapkan
            </button>

        </form>


    </div>


    {{-- KPI CARDS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-6 gap-5">

        {{-- TOTAL GAJI --}}
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">

            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-slate-400">
                        Total Gaji Bersih
                    </p>
                </div>

                <div class="bg-blue-500/10 text-blue-400 p-3 rounded-lg">
                    <i data-lucide="wallet" class="w-5 h-5"></i>
                </div>
            </div>

            <h2 class="text-2xl font-bold text-white mt-5">
                {{ $formatRupiah($totalGaji) }}
            </h2>

            <p class="text-xs text-slate-500 mt-2">
                Total payroll tahun {{ $year }}
            </p>

        </div>


        {{-- GAJI SUDAH DIAMBIL --}}
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">

            <div class="flex justify-between items-center">
                <p class="text-sm text-slate-400">
                    Gaji Sudah Diambil
                </p>

                <div class="bg-amber-500/10 text-amber-400 p-3 rounded-lg">
                    <i data-lucide="hand-coins" class="w-5 h-5"></i>
                </div>
            </div>

            <h2 class="text-2xl font-bold text-amber-300 mt-5">
                {{ $formatRupiah($totalSudahDiambil) }}
            </h2>

            <p class="text-xs text-slate-500 mt-2">
                Akumulasi uang muka payroll
            </p>

        </div>

        {{-- SISA GAJI --}}
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">

            <div class="flex justify-between items-center">
                <p class="text-sm text-slate-400">
                    Sisa Gaji Dibayarkan
                </p>

                <div class="bg-cyan-500/10 text-cyan-400 p-3 rounded-lg">
                    <i data-lucide="wallet-cards" class="w-5 h-5"></i>
                </div>
            </div>

            <h2 class="text-2xl font-bold text-cyan-300 mt-5">
                {{ $formatRupiah($totalSisaGaji) }}
            </h2>

            <p class="text-xs text-slate-500 mt-2">
                Gaji bersih setelah uang muka
            </p>

        </div>


        {{-- JUMLAH SLIP --}}
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">

            <div class="flex justify-between items-center">
                <p class="text-sm text-slate-400">
                    Jumlah Slip Payroll
                </p>

                <div class="bg-orange-500/10 text-orange-400 p-3 rounded-lg">
                    <i data-lucide="files" class="w-5 h-5"></i>
                </div>
            </div>

            <h2 class="text-2xl font-bold text-white mt-5">
                {{ number_format($payrolls->count(), 0, ',', '.') }}
            </h2>

            <p class="text-xs text-slate-500 mt-2">
                Slip gaji pada periode terpilih
            </p>

        </div>


        {{-- POTONGAN --}}
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">

            <div class="flex justify-between items-center">
                <p class="text-sm text-slate-400">
                    Total Potongan
                </p>

                <div class="bg-red-500/10 text-red-400 p-3 rounded-lg">
                    <i data-lucide="trending-down" class="w-5 h-5"></i>
                </div>
            </div>

            <h2 class="text-2xl font-bold text-white mt-5">
                {{ $formatRupiah($totalPotongan) }}
            </h2>

            <p class="text-xs text-slate-500 mt-2">
                Potongan dan sanksi payroll
            </p>

        </div>


        {{-- KARYAWAN --}}
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">

            <div class="flex justify-between items-center">
                <p class="text-sm text-slate-400">
                    Karyawan Aktif
                </p>

                <div class="bg-emerald-500/10 text-emerald-400 p-3 rounded-lg">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
            </div>

            <h2 class="text-2xl font-bold text-white mt-5">
                {{ number_format($jumlahKaryawan, 0, ',', '.') }}
            </h2>

            <p class="text-xs text-slate-500 mt-2">
                Berdasarkan unit bisnis terpilih
            </p>

        </div>

    </div>


    {{-- CHART --}}
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">

            <div>
                <h3 class="text-lg font-bold text-white">
                    Grafik Gaji Bersih Bulanan
                </h3>

                <p class="text-sm text-slate-400 mt-1">
                    Perkembangan total gaji bersih berdasarkan periode payroll.
                </p>
            </div>

            <div class="text-sm text-slate-400 bg-slate-800 px-4 py-2 rounded-lg">
                Tahun {{ $year }}
            </div>

        </div>

        <div class="relative h-80">
            <canvas id="payrollChart"></canvas>
        </div>

    </div>


    {{-- PAYROLL TABLE --}}
    <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden">

        <div class="p-6 border-b border-slate-800">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">

                <div>
                    <h3 class="text-lg font-bold text-white">
                        Ringkasan Payroll
                    </h3>

                    <p class="text-sm text-slate-400 mt-1">
                        Daftar slip gaji berdasarkan filter yang dipilih.
                    </p>
                </div>

                <div class="text-xs text-slate-400">
                    {{ $payrolls->count() }} data payroll
                </div>

            </div>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-slate-800/70 text-slate-400">

                    <tr>
                        <th class="px-6 py-4 font-semibold">No.</th>
                        <th class="px-6 py-4 font-semibold">Karyawan</th>
                        <th class="px-6 py-4 font-semibold">Unit Bisnis</th>
                        <th class="px-6 py-4 font-semibold">Periode</th>
                        <th class="px-6 py-4 font-semibold">Gaji Bersih</th>
                        <th class="px-6 py-4 font-semibold">Sudah Diambil</th>
                        <th class="px-6 py-4 font-semibold">Sisa Gaji</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-800 text-slate-300">

                    @forelse ($payrolls as $index => $payroll)

                        <tr class="hover:bg-slate-800/50 transition">

                            <td class="px-6 py-4 text-slate-500">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="font-semibold text-white">
                                    {{ $payroll->employee->name ?? '-' }}
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                {{ $payroll->employee->businessUnit->name ?? '-' }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ $monthNames[$payroll->period_month] ?? '-' }}
                                {{ $payroll->period_year }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-white whitespace-nowrap">
                                {{ $formatRupiah($payroll->net_amount) }}
                            </td>

                            <td class="px-6 py-4 text-amber-300 whitespace-nowrap">
                                {{ $formatRupiah($payroll->advance_amount ?? 0) }}
                            </td>

                            <td class="px-6 py-4 text-cyan-300 whitespace-nowrap">
                                {{ $formatRupiah(max(0, $payroll->net_amount - ($payroll->advance_amount ?? 0))) }}
                            </td>

                            <td class="px-6 py-4">

                                @if ($payroll->status === 'draft')

                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-amber-500/10 text-amber-400">
                                        Draft
                                    </span>

                                @elseif ($payroll->status === 'paid')

                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-400">
                                        Paid
                                    </span>

                                @else

                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-slate-700 text-slate-300">
                                        {{ ucfirst($payroll->status) }}
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8"
                                class="px-6 py-12 text-center text-slate-500">

                                <div class="flex flex-col items-center gap-3">

                                    <i data-lucide="folder-open"
                                       class="w-10 h-10 text-slate-600"></i>

                                    <p>
                                        Belum ada data payroll pada periode ini.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script type="module">

const monthlyData = @json($monthlyData);

const rupiah = (value) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    }).format(value);
};

const chartElement = document.getElementById('payrollChart');

if (chartElement && window.Chart) {

    new window.Chart(chartElement, {

        type: 'bar',

        data: {

            labels: [
                'Jan', 'Feb', 'Mar', 'Apr',
                'Mei', 'Jun', 'Jul', 'Agu',
                'Sep', 'Okt', 'Nov', 'Des'
            ],

            datasets: [{

                label: 'Gaji Bersih',

                data: monthlyData,

                backgroundColor: '#3B82F6',

                hoverBackgroundColor: '#60A5FA',

                borderRadius: 7,

                maxBarThickness: 42

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            interaction: {
                intersect: false,
                mode: 'index'
            },

            plugins: {

                legend: {
                    display: false
                },

                tooltip: {

                    backgroundColor: '#0F172A',

                    titleColor: '#FFFFFF',

                    bodyColor: '#CBD5E1',

                    borderColor: '#334155',

                    borderWidth: 1,

                    padding: 12,

                    callbacks: {

                        label: function(context) {
                            return 'Gaji Bersih: ' + rupiah(context.raw);
                        }

                    }

                }

            },

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {

                        color: '#94A3B8',

                        callback: function(value) {
                            return 'Rp ' + Number(value).toLocaleString('id-ID');
                        }

                    },

                    grid: {
                        color: 'rgba(148, 163, 184, 0.12)'
                    }

                },

                x: {

                    ticks: {
                        color: '#94A3B8'
                    },

                    grid: {
                        display: false
                    }

                }

            }

        }

    });

}

</script>

@endpush
