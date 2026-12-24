
@extends('layouts.app')

@section('title', 'Data Unit Bisnis - SpotPhoto Payroll')
@section('page-heading', 'Data Unit Bisnis')

@section('content')

<div class="space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">
                Data Unit Bisnis
            </h1>
            <p class="text-sm text-slate-400 mt-1">
                Kelola unit bisnis SpotPhoto.
            </p>
        </div>

        <a href="{{ route('business-units.create') }}"
           class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold transition">
            + Tambah Unit Bisnis
        </a>
    </div>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-xl px-4 py-3">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-500/10 border border-red-500/20 text-red-400 rounded-xl px-4 py-3">
            {{ session('error') }}
        </div>
    @endif

    <!-- FILTER -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">

        <form action="{{ route('business-units.index') }}" method="GET"
              class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div class="md:col-span-2">
                <label class="block text-sm text-slate-400 mb-2">
                    Cari Unit Bisnis
                </label>

                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama atau kode unit..."
                       class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-2">
                    Status
                </label>

                <select name="status"
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-blue-500">

                    <option value="">Semua Status</option>

                    <option value="active" @selected(request('status') == 'active')>
                        Aktif
                    </option>

                    <option value="inactive" @selected(request('status') == 'inactive')>
                        Nonaktif
                    </option>

                </select>
            </div>

            <div class="md:col-span-3 flex justify-end gap-3">
                <a href="{{ route('business-units.index') }}"
                   class="px-5 py-2.5 rounded-xl border border-slate-700 text-slate-300 hover:bg-slate-800">
                    Reset
                </a>

                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-medium">
                    Cari
                </button>
            </div>

        </form>
    </div>

    <!-- TABEL -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">

        <div class="p-5 border-b border-slate-800">
            <h3 class="text-white font-semibold">
                Daftar Unit Bisnis
            </h3>
            <p class="text-sm text-slate-400 mt-1">
                Total {{ $businessUnits->total() }} unit bisnis terdaftar.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-slate-800/70 text-slate-400">
                    <tr>
                        <th class="px-5 py-4">No</th>
                        <th class="px-5 py-4">Nama Unit</th>
                        <th class="px-5 py-4">Kode</th>
                        <th class="px-5 py-4">Jumlah Karyawan</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800">

                    @forelse($businessUnits as $unit)

                        <tr class="hover:bg-slate-800/40 transition">

                            <td class="px-5 py-4 text-slate-400">
                                {{ $businessUnits->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="text-white font-medium">
                                    {{ $unit->name }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <span class="px-3 py-1 rounded-lg bg-slate-800 text-slate-300 font-mono text-xs">
                                    {{ $unit->code }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-slate-300">
                                {{ $unit->employees_count }} orang
                            </td>

                            <td class="px-5 py-4">
                                @if($unit->is_active)
                                    <span class="px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-400 text-xs">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-red-500/10 text-red-400 text-xs">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">

<div class="flex items-center justify-end gap-3">

    <a href="{{ route('business-units.show', $unit) }}"
       class="text-blue-400 hover:text-blue-300">
        Detail
    </a>

    <a href="{{ route('business-units.edit', $unit) }}"
       class="text-amber-400 hover:text-amber-300">
        Edit
    </a>

    <form action="{{ route('business-units.toggle-status', $unit) }}"
          method="POST"
          onsubmit="return confirm('Yakin ingin mengubah status unit bisnis ini?')">
        @csrf
        @method('PATCH')

        @if($unit->is_active)
            <button type="submit"
                    class="text-orange-400 hover:text-orange-300">
                Nonaktifkan
            </button>
        @else
            <button type="submit"
                    class="text-emerald-400 hover:text-emerald-300">
                Aktifkan
            </button>
        @endif
    </form>

    <form action="{{ route('business-units.destroy', $unit) }}"
          method="POST"
          onsubmit="return confirm('Yakin ingin menghapus unit bisnis ini secara permanen?')">
        @csrf
        @method('DELETE')

        <button type="submit"
                class="text-red-400 hover:text-red-300">
            Hapus
        </button>
    </form>

</div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <p class="text-slate-400">
                                    Belum ada data unit bisnis.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="p-5 border-t border-slate-800">
            {{ $businessUnits->links() }}
        </div>

    </div>

</div>

@endsection
