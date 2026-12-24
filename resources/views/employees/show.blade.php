
@extends('layouts.app')

@section('title', 'Detail Karyawan - SpotPhoto Payroll')
@section('page-heading', 'Detail Karyawan')

@section('content')

<div class="max-w-5xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-white">
                Detail Karyawan
            </h1>
            <p class="text-sm text-slate-400 mt-1">
                Informasi lengkap profil dan tarif karyawan.
            </p>
        </div>

        <div class="flex gap-3">

            <a href="{{ route('employees.index') }}"
               class="px-4 py-3 rounded-xl border border-slate-700 text-slate-300 hover:bg-slate-800">
                Kembali
            </a>

            <a href="{{ route('employees.edit', $employee) }}"
               class="px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold">
                Edit Karyawan
            </a>

        </div>

    </div>

    <!-- PROFILE CARD -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">

        <div class="flex flex-col sm:flex-row sm:items-center gap-5">

            <div class="w-16 h-16 rounded-2xl bg-blue-600/20 border border-blue-500/20 flex items-center justify-center">
                <span class="text-2xl font-bold text-blue-400">
                    {{ strtoupper(substr($employee->name, 0, 1)) }}
                </span>
            </div>

            <div class="flex-1">

                <h2 class="text-xl font-bold text-white">
                    {{ $employee->name }}
                </h2>

                <p class="text-sm text-slate-400 mt-1">
                    {{ $employee->employee_code }}
                </p>

            </div>

            <div>
                @if($employee->status === 'active')
                    <span class="px-4 py-2 rounded-full text-sm bg-green-500/10 text-green-400">
                        Aktif
                    </span>
                @else
                    <span class="px-4 py-2 rounded-full text-sm bg-red-500/10 text-red-400">
                        Nonaktif
                    </span>
                @endif
            </div>

        </div>

    </div>

    <!-- INFORMASI -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        <!-- DATA PRIBADI -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">

            <h3 class="text-lg font-semibold text-white mb-5">
                Informasi Karyawan
            </h3>

            <div class="space-y-5">

                <div>
                    <p class="text-xs text-slate-500">Nama Lengkap</p>
                    <p class="text-white font-medium mt-1">
                        {{ $employee->name }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Kode Karyawan</p>
                    <p class="text-blue-400 font-medium mt-1">
                        {{ $employee->employee_code }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Unit Bisnis</p>
                    <p class="text-white font-medium mt-1">
                        {{ $employee->businessUnit->name }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Jabatan</p>
                    <p class="text-white font-medium mt-1">
                        {{ $employee->position->name }}
                    </p>
                </div>

            </div>

        </div>

        <!-- TARIF GAJI -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">

            <h3 class="text-lg font-semibold text-white mb-5">
                Tarif Gaji Harian
            </h3>

            <div class="space-y-5">

                <div class="p-4 bg-slate-800 rounded-xl">
                    <p class="text-xs text-slate-400">
                        Weekday (Senin–Jumat)
                    </p>

                    <p class="text-2xl font-bold text-white mt-2">
                        Rp{{ number_format($employee->weekday_rate, 0, ',', '.') }}
                    </p>
                </div>

                <div class="p-4 bg-slate-800 rounded-xl">
                    <p class="text-xs text-slate-400">
                        Weekend (Sabtu–Minggu)
                    </p>

                    <p class="text-2xl font-bold text-white mt-2">
                        Rp{{ number_format($employee->weekend_rate, 0, ',', '.') }}
                    </p>
                </div>

            </div>

        </div>

    </div>

    <!-- INFORMASI SISTEM -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">

        <h3 class="text-lg font-semibold text-white mb-4">
            Informasi Sistem
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

            <div>
                <p class="text-xs text-slate-500">Tanggal Dibuat</p>
                <p class="text-slate-300 mt-1">
                    {{ $employee->created_at?->format('d F Y, H:i') ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Terakhir Diperbarui</p>
                <p class="text-slate-300 mt-1">
                    {{ $employee->updated_at?->format('d F Y, H:i') ?? '-' }}
                </p>
            </div>

        </div>

    </div>

</div>

@endsection
