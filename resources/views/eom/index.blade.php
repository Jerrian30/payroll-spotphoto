
@extends('layouts.app')

@section('title', 'Employee of the Month')
@section('page-heading', 'Employee of the Month')

@section('content')

@php
    $monthNames = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    $manualScores = \App\Models\EomScore::where('period_month', $month)
        ->where('period_year', $year)
        ->get()
        ->keyBy('employee_id');
@endphp

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-white">
                Employee of the Month
            </h1>
            <p class="text-sm text-slate-400 mt-1">
                Evaluasi performa dan pemilihan karyawan terbaik setiap bulan.
            </p>
        </div>

        <div class="inline-flex items-center gap-2 bg-blue-500/10 border border-blue-500/20 rounded-lg px-4 py-2">
            <i data-lucide="trophy" class="w-5 h-5 text-blue-400"></i>
            <span class="text-sm font-medium text-blue-300">
                Performance Management
            </span>
        </div>
    </div>

    {{-- NOTIFICATION --}}
    @if(session('success'))
        <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 rounded-xl p-4">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-500/10 border border-red-500/30 text-red-300 rounded-xl p-4">
            <p class="font-semibold mb-2">Terjadi kesalahan:</p>
            <ul class="list-disc pl-5 space-y-1 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FILTER --}}
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
        <div class="flex items-center gap-2 mb-4">
            <i data-lucide="sliders-horizontal" class="w-5 h-5 text-blue-400"></i>
            <h3 class="font-semibold text-white">Filter EOM</h3>
        </div>

        <form method="GET" action="{{ route('eom.index') }}"
            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">

            {{-- BULAN --}}
            <div>
                <label class="block text-sm text-slate-400 mb-2">Bulan</label>
                <select name="month"
                    class="w-full bg-slate-950 border border-slate-700 text-white rounded-lg px-3 py-2.5 focus:outline-none focus:border-blue-500">
                    @foreach($monthNames as $number => $name)
                        <option value="{{ $number }}" class="bg-slate-900"
                            {{ $month == $number ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- TAHUN --}}
            <div>
                <label class="block text-sm text-slate-400 mb-2">Tahun</label>
                <input type="number" name="year"
                    value="{{ $year }}"
                    min="2000" max="2100" required
                    class="w-full bg-slate-950 border border-slate-700 text-white rounded-lg px-3 py-2.5 focus:outline-none focus:border-blue-500">
            </div>

            {{-- UNIT BISNIS --}}
            <div>
                <label class="block text-sm text-slate-400 mb-2">Unit Bisnis</label>
                <select name="unit"
                    class="w-full bg-slate-950 border border-slate-700 text-white rounded-lg px-3 py-2.5 focus:outline-none focus:border-blue-500">

                    <option value="">Semua Unit</option>

                    @foreach($businessUnits as $businessUnit)
                        <option value="{{ $businessUnit->id }}"
                            {{ $unitId == $businessUnit->id ? 'selected' : '' }}>
                            {{ $businessUnit->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- JABATAN --}}
            <div>
                <label class="block text-sm text-slate-400 mb-2">Jabatan</label>
                <select name="position"
                    class="w-full bg-slate-950 border border-slate-700 text-white rounded-lg px-3 py-2.5 focus:outline-none focus:border-blue-500">

                    <option value="">Semua Jabatan</option>

                    @foreach($positions as $position)
                        <option value="{{ $position->id }}"
                            {{ $positionId == $position->id ? 'selected' : '' }}>
                            {{ $position->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- TOMBOL --}}
            <div class="flex items-end">
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-500 text-white font-medium rounded-lg px-4 py-2.5 transition flex items-center justify-center gap-2">
                    <i data-lucide="search" class="w-4 h-4"></i>
                    Tampilkan
                </button>
            </div>

        </form>
    </div>



    {{-- PERIODE --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-white">
                Ranking {{ $monthNames[$month] ?? $month }} {{ $year }}
            </h2>
            <p class="text-sm text-slate-400 mt-1">
                Ranking dihitung berdasarkan data Payroll dan penilaian manual.
            </p>
        </div>
    </div>

    {{-- RANKING PER UNIT --}}
    @forelse($results as $unit)

        <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden">

            {{-- UNIT HEADER --}}
            <div class="px-5 py-4 border-b border-slate-800 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-blue-500/10 flex items-center justify-center">
                        <i data-lucide="building-2" class="w-5 h-5 text-blue-400"></i>
                    </div>

                    <div>
                        <h3 class="font-bold text-white">
                            {{ $unit['business_unit_name'] }}
                        </h3>
                        <p class="text-xs text-slate-400">
                            {{ count($unit['employees']) }} karyawan
                        </p>
                    </div>
                </div>

                <span class="text-xs bg-slate-800 text-slate-300 px-3 py-1.5 rounded-full">
                    {{ $monthNames[$month] ?? $month }} {{ $year }}
                </span>
            </div>

            @if(count($unit['employees']) > 0)

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left whitespace-nowrap">

                        <thead class="bg-slate-950/70 text-slate-400 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-4 text-center">Rank</th>
                                <th class="px-4 py-4">Nama Karyawan</th>
                                <th class="px-4 py-4 text-center">Kehadiran<br>20%</th>
                                <th class="px-4 py-4 text-center">Kedisiplinan<br>15%</th>
                                <th class="px-4 py-4 text-center">Tanggung Jawab<br>15%</th>
                                <th class="px-4 py-4 text-center">Kepatuhan SOP<br>20%</th>
                                <th class="px-4 py-4 text-center">Kualitas Kerja<br>10%</th>
                                <th class="px-4 py-4 text-center">Pelayanan<br>10%</th>
                                <th class="px-4 py-4 text-center">Inisiatif<br>10%</th>
                                <th class="px-4 py-4 text-center">Total Skor</th>
                                <th class="px-4 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-800">

                            @foreach($unit['employees'] as $index => $employee)

                                @php
                                    $manual = $manualScores->get($employee['employee_id']);
                                    $rank = $index + 1;
                                @endphp

                                <tr class="hover:bg-slate-800/50 transition">

                                    {{-- RANK --}}
                                    <td class="px-4 py-4 text-center">
                                        @if($rank === 1)
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-amber-500/15 text-amber-400 font-bold">
                                                1
                                            </span>
                                        @elseif($rank === 2)
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-slate-500/20 text-slate-300 font-bold">
                                                2
                                            </span>
                                        @elseif($rank === 3)
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-orange-500/15 text-orange-400 font-bold">
                                                3
                                            </span>
                                        @else
                                            <span class="text-slate-400 font-medium">{{ $rank }}</span>
                                        @endif
                                    </td>

                                    {{-- NAMA --}}
                                    <td class="px-4 py-4">
                                        <span class="font-semibold text-white">
                                            {{ $employee['employee_name'] }}
                                        </span>
                                    </td>

                                    {{-- KOMPONEN SKOR --}}
                                    @foreach([
                                        'attendance',
                                        'discipline',
                                        'responsibility',
                                        'sop',
                                        'quality',
                                        'service',
                                        'initiative'
                                    ] as $scoreKey)
                                        <td class="px-4 py-4 text-center text-slate-300 tabular-nums">
                                            {{ number_format($employee['scores'][$scoreKey], 2, ',', '.') }}
                                        </td>
                                    @endforeach

                                    {{-- TOTAL --}}
                                    <td class="px-4 py-4 text-center">
                                        <span class="inline-flex items-center bg-blue-500/10 text-blue-300 border border-blue-500/20 rounded-lg px-3 py-1.5 font-bold tabular-nums">
                                            {{ number_format($employee['total_score'], 2, ',', '.') }}
                                        </span>
                                    </td>

                                    {{-- AKSI --}}
                                    <td class="px-4 py-4 text-center">
                                        <button type="button"
                                            onclick="toggleScore('score-{{ $employee['employee_id'] }}')"
                                            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-500 text-white px-3 py-2 rounded-lg text-xs font-medium transition">
                                            <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                            Nilai
                                        </button>
                                    </td>

                                </tr>

                                {{-- FORM PENILAIAN --}}
                                <tr id="score-{{ $employee['employee_id'] }}" class="hidden">
                                    <td colspan="11" class="px-5 py-5 bg-slate-950/70">

                                        <div class="max-w-5xl">
                                            <div class="mb-4">
                                                <h4 class="font-semibold text-white">
                                                    Penilaian Manual
                                                </h4>
                                                <p class="text-xs text-slate-400 mt-1">
                                                    {{ $employee['employee_name'] }} —
                                                    {{ $unit['business_unit_name'] }}
                                                </p>
                                            </div>

                                            <form method="POST"
                                                action="{{ route('eom.scores.store') }}">
                                                @csrf

                                                <input type="hidden" name="employee_id"
                                                    value="{{ $employee['employee_id'] }}">

                                                <input type="hidden" name="period_month"
                                                    value="{{ $month }}">

                                                <input type="hidden" name="period_year"
                                                    value="{{ $year }}">

                                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                                                    <div>
                                                        <label class="block text-sm text-slate-300 mb-2">
                                                            Kualitas Kerja <span class="text-blue-400">(10%)</span>
                                                        </label>
                                                        <input type="number"
                                                            name="quality_score"
                                                            min="0" max="100" required
                                                            value="{{ $manual->quality_score ?? 0 }}"
                                                            class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg px-3 py-2.5 focus:outline-none focus:border-blue-500">
                                                    </div>

                                                    <div>
                                                        <label class="block text-sm text-slate-300 mb-2">
                                                            Pelayanan <span class="text-blue-400">(10%)</span>
                                                        </label>
                                                        <input type="number"
                                                            name="service_score"
                                                            min="0" max="100" required
                                                            value="{{ $manual->service_score ?? 0 }}"
                                                            class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg px-3 py-2.5 focus:outline-none focus:border-blue-500">
                                                    </div>

                                                    <div>
                                                        <label class="block text-sm text-slate-300 mb-2">
                                                            Inisiatif <span class="text-blue-400">(10%)</span>
                                                        </label>
                                                        <input type="number"
                                                            name="initiative_score"
                                                            min="0" max="100" required
                                                            value="{{ $manual->initiative_score ?? 0 }}"
                                                            class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg px-3 py-2.5 focus:outline-none focus:border-blue-500">
                                                    </div>

                                                </div>

                                                <div class="flex flex-wrap gap-3 mt-5">
                                                    <button type="submit"
                                                        class="bg-emerald-600 hover:bg-emerald-500 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition">
                                                        Simpan Penilaian
                                                    </button>

                                                    <button type="button"
                                                        onclick="toggleScore('score-{{ $employee['employee_id'] }}')"
                                                        class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-5 py-2.5 rounded-lg text-sm transition">
                                                        Batal
                                                    </button>
                                                </div>

                                            </form>
                                        </div>

                                    </td>
                                </tr>

                            @endforeach

                        </tbody>
                    </table>
                </div>

                {{-- KETERANGAN --}}
                <div class="px-5 py-3 border-t border-slate-800">
                    <p class="text-xs text-slate-500">
                        Total skor menggunakan bobot penilaian 100%.
                        Klik tombol Nilai untuk menginput atau memperbarui skor manual.
                    </p>
                </div>

            @else

                <div class="p-8 text-center">
                    <i data-lucide="users" class="w-10 h-10 text-slate-600 mx-auto mb-3"></i>
                    <p class="text-slate-400 text-sm">
                        Belum ada karyawan dengan data Payroll pada periode ini.
                    </p>
                </div>

            @endif

        </div>

    @empty

        <div class="bg-slate-900 border border-slate-800 rounded-xl p-10 text-center">
            <i data-lucide="clipboard-list" class="w-12 h-12 text-slate-600 mx-auto mb-4"></i>
            <h3 class="text-white font-semibold mb-2">
                Belum Ada Data Ranking
            </h3>
            <p class="text-sm text-slate-400">
                Belum ada data Payroll untuk periode
                {{ $monthNames[$month] ?? $month }} {{ $year }}.
            </p>
        </div>

    @endforelse

</div>

@endsection

@push('scripts')
<script>
    function toggleScore(id) {
        const element = document.getElementById(id);

        if (!element) return;

        element.classList.toggle('hidden');
    }

    if (window.lucide) {
        lucide.createIcons();
    }
</script>
@endpush
