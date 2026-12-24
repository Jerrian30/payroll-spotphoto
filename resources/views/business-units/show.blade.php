
@extends('layouts.app')

@section('title', 'Detail Unit Bisnis - SpotPhoto Payroll')
@section('page-heading', 'Detail Unit Bisnis')

@section('content')

<div class="space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">
                Detail Unit Bisnis
            </h1>
            <p class="text-sm text-slate-400 mt-1">
                Informasi lengkap unit bisnis.
            </p>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('business-units.index') }}"
               class="px-4 py-3 rounded-xl border border-slate-700 text-slate-300 hover:bg-slate-800">
                Kembali
            </a>

            <a href="{{ route('business-units.edit', $businessUnit) }}"
               class="px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-500 text-white">
                Edit Unit
            </a>
        </div>
    </div>

    <!-- INFORMASI UNIT -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 md:p-8">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

            <div>
                <p class="text-sm text-slate-400 mb-2">
                    Nama Unit Bisnis
                </p>

                <h2 class="text-3xl font-bold text-white">
                    {{ $businessUnit->name }}
                </h2>

                <p class="text-sm text-slate-400 mt-3">
                    Kode Unit:
                    <span class="text-blue-400 font-mono font-semibold">
                        {{ $businessUnit->code }}
                    </span>
                </p>
            </div>

            <div>
                @if($businessUnit->is_active)
                    <span class="inline-flex px-4 py-2 rounded-full bg-emerald-500/10 text-emerald-400 text-sm font-medium">
                        Aktif
                    </span>
                @else
                    <span class="inline-flex px-4 py-2 rounded-full bg-red-500/10 text-red-400 text-sm font-medium">
                        Nonaktif
                    </span>
                @endif
            </div>

        </div>

        <div class="border-t border-slate-800 my-6"></div>

        <!-- STATISTIK -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div class="bg-slate-800 rounded-xl p-5">
                <p class="text-sm text-slate-400">
                    Total Karyawan
                </p>

                <h3 class="text-3xl font-bold text-white mt-2">
                    {{ $businessUnit->employees_count }}
                </h3>

                <p class="text-xs text-slate-500 mt-1">
                    Seluruh karyawan terdaftar
                </p>
            </div>

            <div class="bg-slate-800 rounded-xl p-5">
                <p class="text-sm text-slate-400">
                    Karyawan Aktif
                </p>

                <h3 class="text-3xl font-bold text-emerald-400 mt-2">
                    {{ $businessUnit->employees()->where('status', 'active')->count() }}
                </h3>

                <p class="text-xs text-slate-500 mt-1">
                    Karyawan berstatus aktif
                </p>
            </div>

            <div class="bg-slate-800 rounded-xl p-5">
                <p class="text-sm text-slate-400">
                    Karyawan Nonaktif
                </p>

                <h3 class="text-3xl font-bold text-red-400 mt-2">
                    {{ $businessUnit->employees()->where('status', 'inactive')->count() }}
                </h3>

                <p class="text-xs text-slate-500 mt-1">
                    Karyawan berstatus nonaktif
                </p>
            </div>

        </div>

    </div>

    <!-- DAFTAR KARYAWAN -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">

        <div class="p-5 border-b border-slate-800">
            <h3 class="text-white font-semibold">
                Daftar Karyawan
            </h3>

            <p class="text-sm text-slate-400 mt-1">
                Karyawan yang terdaftar pada {{ $businessUnit->name }}.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-slate-800/70 text-slate-400">
                    <tr>
                        <th class="px-5 py-4">No</th>
                        <th class="px-5 py-4">Kode</th>
                        <th class="px-5 py-4">Nama Karyawan</th>
                        <th class="px-5 py-4">Jabatan</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800">

                    @forelse($employees as $employee)

                        <tr class="hover:bg-slate-800/40">

                            <td class="px-5 py-4 text-slate-400">
                                {{ $employees->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 text-slate-300 font-mono text-xs">
                                {{ $employee->employee_code }}
                            </td>

                            <td class="px-5 py-4 text-white font-medium">
                                {{ $employee->name }}
                            </td>

                            <td class="px-5 py-4 text-slate-300">
                                {{ $employee->position?->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                @if($employee->status === 'active')
                                    <span class="px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-400 text-xs">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-red-500/10 text-red-400 text-xs">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('employees.show', $employee) }}"
                                   class="text-blue-400 hover:text-blue-300">
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-slate-400">
                                Belum ada karyawan pada unit bisnis ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="p-5 border-t border-slate-800">
            {{ $employees->links() }}
        </div>

    </div>

</div>

@endsection
