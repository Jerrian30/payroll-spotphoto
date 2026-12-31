
@extends('layouts.app')

@section('content')
<div class="max-w-3xl space-y-6">

    {{-- Header --}}
    <div>
        <a href="{{ route('inventory.items.index') }}"
           class="text-sm text-indigo-400 hover:text-indigo-300">
            ← Kembali ke Master Barang
        </a>

        <h1 class="text-2xl font-bold text-white mt-3">
            Edit Barang
        </h1>

        <p class="text-sm text-gray-400 mt-1">
            Perbarui informasi dasar barang persediaan.
        </p>
    </div>

    {{-- Informasi Kode Barang --}}
    <div class="rounded-2xl border border-indigo-500/30 bg-indigo-500/10 p-5">
        <p class="text-sm text-indigo-300 font-medium">
            Kode Barang
        </p>

        <h2 class="text-2xl font-bold text-white mt-2 font-mono">
            {{ $item->item_code }}
        </h2>

        <p class="text-xs text-gray-400 mt-2">
            Kode dibuat otomatis oleh sistem dan tidak dapat diubah.
        </p>
    </div>

    {{-- Form --}}
    <div class="rounded-2xl border border-white/10 bg-gray-900 p-6">

        <form action="{{ route('inventory.items.update', $item) }}"
              method="POST"
              class="space-y-5">

            @csrf
            @method('PUT')

            {{-- Unit Bisnis --}}
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">
                    Unit Bisnis <span class="text-red-400">*</span>
                </label>

                <select name="business_unit_id"
                        id="business_unit_id"
                        required
                        class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                    @foreach($businessUnits as $unit)
                        <option value="{{ $unit->id }}"
                            @selected(old('business_unit_id', $item->business_unit_id) == $unit->id)>
                            {{ $unit->name }}
                        </option>
                    @endforeach

                </select>

                @error('business_unit_id')
                    <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Kategori --}}
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">
                    Kategori Barang <span class="text-red-400">*</span>
                </label>

                <select name="inventory_category_id"
                        id="inventory_category_id"
                        required
                        class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                    <option value="">Pilih Kategori</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(old('inventory_category_id', $item->inventory_category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>

                @error('inventory_category_id')
                    <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nama Barang --}}
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">
                    Nama Barang <span class="text-red-400">*</span>
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $item->name) }}"
                       required
                       maxlength="255"
                       class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                @error('name')
                    <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Satuan --}}
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">
                    Satuan <span class="text-red-400">*</span>
                </label>

                <input type="text"
                       name="unit"
                       value="{{ old('unit', $item->unit) }}"
                       required
                       maxlength="30"
                       placeholder="Contoh: Kg, Liter, Pcs, Pack"
                       class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                @error('unit')
                    <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t border-white/10">

                <a href="{{ route('inventory.items.index') }}"
                   class="text-center rounded-xl border border-gray-700 px-5 py-3 text-gray-300 hover:bg-gray-800 transition">
                    Batal
                </a>

                <button type="submit"
                        class="rounded-xl bg-indigo-600 hover:bg-indigo-500 px-5 py-3 text-white font-semibold transition">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>
@endsection
