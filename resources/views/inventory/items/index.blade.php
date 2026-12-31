
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Master Barang</h1>
            <p class="text-sm text-gray-400 mt-1">
                Kelola daftar barang persediaan setiap unit bisnis.
            </p>
        </div>

        <a href="{{ route('inventory.items.create') }}"
           class="inline-flex justify-center items-center rounded-xl bg-indigo-600 hover:bg-indigo-500 px-5 py-3 text-sm font-semibold text-white">
            + Tambah Barang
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

    @if($errors->any())
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-300">
            Periksa kembali data yang dimasukkan.
        </div>
    @endif

    {{-- Filter --}}
    <div class="rounded-2xl border border-white/10 bg-gray-900 p-5">
        <form method="GET"
              action="{{ route('inventory.items.index') }}"
              class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

            <div>
                <label class="block text-xs font-medium text-gray-400 mb-2">
                    Cari Barang
                </label>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Nama atau kode barang..."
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
                    Kategori
                </label>
                <select name="inventory_category_id"
                        class="w-full rounded-xl border border-gray-700 bg-gray-800 px-3 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(request('inventory_category_id') == $category->id)>
                            {{ $category->name }}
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

            <div class="md:col-span-2 lg:col-span-4 flex flex-wrap gap-2">
                <button type="submit"
                        class="rounded-xl bg-indigo-600 hover:bg-indigo-500 px-5 py-2.5 text-sm font-semibold text-white">
                    Terapkan Filter
                </button>

                <a href="{{ route('inventory.items.index') }}"
                   class="rounded-xl border border-gray-700 hover:bg-gray-800 px-5 py-2.5 text-sm text-gray-300">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- Tabel --}}
    <div class="rounded-2xl border border-white/10 bg-gray-900 overflow-hidden">

        <div class="p-5 border-b border-white/10">
            <h2 class="font-semibold text-white">Daftar Barang</h2>
            <p class="text-xs text-gray-400 mt-1">
                Total {{ $items->total() }} barang terdaftar.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-800/70 text-gray-400">
                    <tr>
                        <th class="px-5 py-4 font-medium">No.</th>
                        <th class="px-5 py-4 font-medium">Kode Barang</th>
                        <th class="px-5 py-4 font-medium">Nama Barang</th>
                        <th class="px-5 py-4 font-medium">Kategori</th>
                        <th class="px-5 py-4 font-medium">Unit Bisnis</th>
                        <th class="px-5 py-4 font-medium">Stok Saat Ini</th>
                        <th class="px-5 py-4 font-medium">Status</th>
                        <th class="px-5 py-4 font-medium text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-white/5 text-gray-300">
                    @forelse($items as $index => $item)
                        <tr class="hover:bg-white/[0.03]">

                            <td class="px-5 py-4">
                                {{ $items->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4 font-mono text-xs text-indigo-300">
                                {{ $item->item_code }}
                            </td>

                            <td class="px-5 py-4 font-medium text-white">
                                {{ $item->name }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $item->category->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $item->businessUnit->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-white">
                                {{ number_format((float) $item->current_stock, 3, ',', '.') }}
                                <span class="text-xs font-normal text-gray-400">
                                    {{ $item->unit }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                @if($item->is_active)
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

                                    <a href="{{ route('inventory.items.edit', $item) }}"
                                       class="text-indigo-400 hover:text-indigo-300">
                                        Edit
                                    </a>

                                    <form action="{{ route('inventory.items.destroy', $item) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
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
                            <td colspan="8" class="px-5 py-12 text-center text-gray-500">
                                Belum ada data barang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($items->hasPages())
            <div class="border-t border-white/10 p-5">
                {{ $items->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
