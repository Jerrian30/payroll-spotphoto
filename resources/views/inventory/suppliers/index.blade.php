
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Data Supplier</h1>
            <p class="text-sm text-gray-400 mt-1">
                Kelola pemasok barang untuk setiap unit bisnis.
            </p>
        </div>

        <a href="{{ route('inventory.suppliers.create') }}"
           class="inline-flex justify-center rounded-xl bg-indigo-600 hover:bg-indigo-500 px-5 py-3 text-sm font-semibold text-white">
            + Tambah Supplier
        </a>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-500/30 bg-green-500/10 p-4 text-sm text-green-300">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-300">
            {{ session('error') }}
        </div>
    @endif

    {{-- Filter --}}
    <div class="rounded-2xl border border-white/10 bg-gray-900 p-5">
        <form method="GET"
              action="{{ route('inventory.suppliers.index') }}"
              class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label class="block text-xs font-medium text-gray-400 mb-2">
                    Cari Supplier
                </label>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Nama, kontak, atau nomor telepon..."
                       class="w-full rounded-xl border border-gray-700 bg-gray-800 px-3 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-400 mb-2">
                    Unit Bisnis
                </label>
                <select name="business_unit_id"
                        class="w-full rounded-xl border border-gray-700 bg-gray-800 px-3 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    <option value="">Semua Unit</option>

                    @foreach($businessUnits as $unit)
                        <option value="{{ $unit->id }}"
                            @selected(request('business_unit_id') == $unit->id)>
                            {{ $unit->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-400 mb-2">
                    Status
                </label>
                <select name="status"
                        class="w-full rounded-xl border border-gray-700 bg-gray-800 px-3 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="active" @selected(request('status') === 'active')>
                        Aktif
                    </option>
                    <option value="inactive" @selected(request('status') === 'inactive')>
                        Tidak Aktif
                    </option>
                </select>
            </div>

            <div class="md:col-span-3 flex gap-2">
                <button type="submit"
                        class="rounded-xl bg-indigo-600 hover:bg-indigo-500 px-5 py-2.5 text-sm font-semibold text-white">
                    Terapkan Filter
                </button>

                <a href="{{ route('inventory.suppliers.index') }}"
                   class="rounded-xl border border-gray-700 hover:bg-gray-800 px-5 py-2.5 text-sm text-gray-300">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- Tabel Supplier --}}
    <div class="rounded-2xl border border-white/10 bg-gray-900 overflow-hidden">

        <div class="p-5 border-b border-white/10">
            <h2 class="font-semibold text-white">Daftar Supplier</h2>
            <p class="text-xs text-gray-400 mt-1">
                Total {{ $suppliers->total() }} supplier terdaftar.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-800/70 text-gray-400">
                    <tr>
                        <th class="px-5 py-4 font-medium">No.</th>
                        <th class="px-5 py-4 font-medium">Nama Supplier</th>
                        <th class="px-5 py-4 font-medium">Kontak</th>
                        <th class="px-5 py-4 font-medium">Telepon</th>
                        <th class="px-5 py-4 font-medium">Unit Bisnis</th>
                        <th class="px-5 py-4 font-medium">Status</th>
                        <th class="px-5 py-4 font-medium text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-white/5 text-gray-300">
                    @forelse($suppliers as $index => $supplier)
                        <tr class="hover:bg-white/[0.03]">

                            <td class="px-5 py-4">
                                {{ $suppliers->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="font-medium text-white">
                                    {{ $supplier->name }}
                                </div>
                                @if($supplier->email)
                                    <div class="text-xs text-gray-500 mt-1">
                                        {{ $supplier->email }}
                                    </div>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                {{ $supplier->contact_person ?: '-' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $supplier->phone ?: '-' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $supplier->businessUnit->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                @if($supplier->is_active)
                                    <span class="rounded-full bg-green-500/10 px-3 py-1 text-xs text-green-400">
                                        Aktif
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-700 px-3 py-1 text-xs text-gray-400">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-end items-center gap-3">

                                    <a href="{{ route('inventory.suppliers.edit', $supplier) }}"
                                       class="text-indigo-400 hover:text-indigo-300">
                                        Edit
                                    </a>

                                    <form action="{{ route('inventory.suppliers.destroy', $supplier) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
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
                            <td colspan="7" class="px-5 py-12 text-center text-gray-500">
                                Belum ada data supplier.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($suppliers->hasPages())
            <div class="border-t border-white/10 p-5">
                {{ $suppliers->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
