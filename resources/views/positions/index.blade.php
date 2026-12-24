@extends('layouts.app')

@section('title', 'Data Jabatan - SpotPhoto Payroll')
@section('page-heading', 'Data Jabatan')

@section('content')

<div class="space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-white">
                Data Jabatan
            </h1>

            <p class="text-sm text-slate-400 mt-1">
                Kelola daftar jabatan karyawan SpotPhoto.
            </p>
        </div>

        <a href="{{ route('positions.create') }}"
           class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold">
            + Tambah Jabatan
        </a>

    </div>

    <!-- NOTIFICATION -->
    @if(session('success'))
        <div class="rounded-xl border border-green-500/30 bg-green-500/10 px-4 py-3 text-green-300">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-red-300">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-red-300">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FILTER -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">

        <form method="GET"
              action="{{ route('positions.index') }}"
              class="grid grid-cols-1 md:grid-cols-3 gap-3">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nama jabatan..."
                   class="bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-blue-500">

            <select name="status"
                    class="bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white">

                <option value="">Semua Status</option>

                <option value="active"
                    @selected(request('status') === 'active')>
                    Aktif
                </option>

                <option value="inactive"
                    @selected(request('status') === 'inactive')>
                    Nonaktif
                </option>

            </select>

            <div class="flex gap-2">

                <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-500 rounded-xl px-4 py-3 text-white font-semibold">
                    Cari
                </button>

                <a href="{{ route('positions.index') }}"
                   class="border border-slate-700 rounded-xl px-4 py-3 text-slate-300 hover:bg-slate-800">
                    Reset
                </a>

            </div>

        </form>

    </div>

    <!-- TABLE -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">

        <div class="p-5 border-b border-slate-800">
            <h2 class="text-lg font-semibold text-white">
                Daftar Jabatan
            </h2>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left whitespace-nowrap">

                <thead class="bg-slate-800 text-slate-400 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Nama Jabatan</th>
                        <th class="px-5 py-4">Jumlah Karyawan</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800 text-slate-300">

                    @forelse($positions as $position)

                        <tr class="hover:bg-slate-800/60 transition">

                            <td class="px-5 py-4">
                                {{ $positions->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-white">
                                {{ $position->name }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $position->employees_count }} orang
                            </td>

                            <td class="px-5 py-4">

                                @if($position->is_active)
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

                                <div class="flex justify-center items-center gap-3">

                                    <a href="{{ route('positions.show', $position) }}"
                                       class="text-blue-400 hover:text-blue-300">
                                        Detail
                                    </a>

                                    <a href="{{ route('positions.edit', $position) }}"
                                       class="text-amber-400 hover:text-amber-300">
                                        Edit
                                    </a>

                                    @if($position->is_active && $position->employees_count == 0)

                                        <form action="{{ route('positions.destroy', $position) }}"
                                              method="POST"
                                              onsubmit="return confirm('Nonaktifkan jabatan ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-red-400 hover:text-red-300">
                                                Nonaktifkan
                                            </button>

                                        </form>

                                        <form action="{{ route('positions.destroy', $position->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus jabatan ini secara permanen?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-red-400 hover:text-red-300">
                                                Hapus
                                            </button>
                                        </form>


                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-slate-500">
                                Belum ada data jabatan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="p-5 border-t border-slate-800">
            {{ $positions->links() }}
        </div>

    </div>

</div>

@endsection
