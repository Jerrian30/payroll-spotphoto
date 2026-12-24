@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Data Karyawan</h1>
            <p class="text-sm text-gray-400 mt-1">
                Kelola informasi dan tarif gaji seluruh karyawan.
            </p>
        </div>

        <a href="{{ route('employees.create') }}"
           class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold transition">
            + Tambah Karyawan
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-500/30 bg-green-500/10 px-4 py-3 text-green-300">
            {{ session('success') }}
        </div>
    @endif

    {{-- Summary --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="rounded-2xl border border-white/10 bg-gray-900 p-5">
            <p class="text-sm text-gray-400">Total Karyawan Ditampilkan</p>
            <h2 class="text-3xl font-bold text-white mt-2">
                {{ $employees->total() }}
            </h2>
        </div>

        <div class="rounded-2xl border border-white/10 bg-gray-900 p-5">
            <p class="text-sm text-gray-400">Halaman Saat Ini</p>
            <h2 class="text-3xl font-bold text-white mt-2">
                {{ $employees->currentPage() }}
            </h2>
        </div>
    </div>

    {{-- Filter --}}
    <div class="rounded-2xl border border-white/10 bg-gray-900 p-5">
        <form method="GET" action="{{ route('employees.index') }}"
              class="grid grid-cols-1 md:grid-cols-4 gap-3">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nama atau kode..."
                   class="rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white placeholder-gray-500 focus:border-indigo-500 focus:outline-none">

            <select name="business_unit_id"
                    class="rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">
                <option value="">Semua Unit Bisnis</option>
                @foreach($businessUnits as $unit)
                    <option value="{{ $unit->id }}"
                        @selected(request('business_unit_id') == $unit->id)>
                        {{ $unit->name }}
                    </option>
                @endforeach
            </select>

            <select name="status"
                    class="rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">
                <option value="">Semua Status</option>
                <option value="active" @selected(request('status') == 'active')>
                    Aktif
                </option>
                <option value="inactive" @selected(request('status') == 'inactive')>
                    Nonaktif
                </option>
            </select>

            <div class="flex gap-2">
                <button type="submit"
                        class="flex-1 rounded-xl bg-indigo-600 hover:bg-indigo-500 px-4 py-3 text-white font-semibold">
                    Cari
                </button>

                <a href="{{ route('employees.index') }}"
                   class="rounded-xl border border-gray-700 px-4 py-3 text-gray-300 hover:bg-gray-800">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Tabel --}}
    <div class="rounded-2xl border border-white/10 bg-gray-900 overflow-hidden">

        <div class="p-5 border-b border-white/10">
            <h2 class="text-lg font-semibold text-white">Daftar Karyawan</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left whitespace-nowrap">

                <thead class="bg-gray-800 text-gray-400 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Kode</th>
                        <th class="px-5 py-4">Nama Karyawan</th>
                        <th class="px-5 py-4">Unit Bisnis</th>
                        <th class="px-5 py-4">Jabatan</th>
                        <th class="px-5 py-4 text-right">Tarif Weekday</th>
                        <th class="px-5 py-4 text-right">Tarif Weekend</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-white/5 text-gray-300">

                    @forelse($employees as $employee)
                        <tr class="hover:bg-gray-800/70 transition">

                            <td class="px-5 py-4">
                                {{ $employees->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-mono text-indigo-300">
                                {{ $employee->employee_code }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-white">
                                {{ $employee->name }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $employee->businessUnit->name }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $employee->position->name }}
                            </td>

                            <td class="px-5 py-4 text-right">
                                Rp{{ number_format($employee->weekday_rate, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-right">
                                Rp{{ number_format($employee->weekend_rate, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                @if($employee->status === 'active')
                                    <span class="px-3 py-1 rounded-full text-xs bg-green-500/10 text-green-400">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs bg-red-500/10 text-red-400">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-3">

                                    <a href="{{ route('employees.show', $employee) }}"
                                       class="text-blue-400 hover:text-blue-300">
                                        Detail
                                    </a>

                                    <a href="{{ route('employees.edit', $employee) }}"
                                       class="text-amber-400 hover:text-amber-300">
                                        Edit
                                    </a>

                                    @if($employee->status === 'active')
                                        <form action="{{ route('employees.destroy', $employee) }}"
                                              method="POST"
                                              onsubmit="return confirm('Nonaktifkan karyawan ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-red-400 hover:text-red-300">
                                                Nonaktifkan
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-12 text-center text-gray-500">
                                Belum ada data karyawan.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-white/10">
            {{ $employees->links() }}
        </div>

    </div>

</div>
@endsection
