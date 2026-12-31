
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
            Tambah Barang
        </h1>

        <p class="text-sm text-gray-400 mt-1">
            Masukkan informasi dasar barang persediaan.
        </p>
    </div>

    {{-- Form --}}
    <div class="rounded-2xl border border-white/10 bg-gray-900 p-6">

        <form action="{{ route('inventory.items.store') }}"
              method="POST"
              class="space-y-5">

            @csrf

            {{-- Unit Bisnis --}}
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">
                    Unit Bisnis <span class="text-red-400">*</span>
                </label>

                <select name="business_unit_id"
                        id="business_unit_id"
                        required
                        class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                    <option value="">Pilih Unit Bisnis</option>

                    @foreach($businessUnits as $unit)
                        <option value="{{ $unit->id }}"
                            @selected(old('business_unit_id') == $unit->id)>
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
                                data-business-unit="{{ $category->business_unit_id }}"
                            @selected(old('inventory_category_id') == $category->id)>
                            {{ $category->name }} - {{ $category->businessUnit->name ?? '' }}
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
                       value="{{ old('name') }}"
                       required
                       maxlength="255"
                       placeholder="Contoh: Biji Kopi Arabika"
                       class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white placeholder-gray-500 focus:border-indigo-500 focus:outline-none">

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
                       value="{{ old('unit') }}"
                       required
                       maxlength="30"
                       placeholder="Contoh: Kg, Liter, Pcs, Pack"
                       class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white placeholder-gray-500 focus:border-indigo-500 focus:outline-none">

                @error('unit')
                    <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Informasi Kode Otomatis --}}
            <div class="rounded-xl border border-indigo-500/30 bg-indigo-500/10 p-4">
                <p class="text-sm font-semibold text-indigo-300">
                    Kode Barang Otomatis
                </p>

                <p class="text-sm text-gray-400 mt-1">
                    Kode barang akan dibuat otomatis setelah data disimpan.
                </p>

                <p class="text-xs text-gray-500 mt-2">
                    Contoh: SP1-BRG-0001 atau SP2-BRG-0001
                </p>
            </div>

            {{-- Tombol --}}
            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t border-white/10">

                <a href="{{ route('inventory.items.index') }}"
                   class="text-center rounded-xl border border-gray-700 px-5 py-3 text-gray-300 hover:bg-gray-800 transition">
                    Batal
                </a>

                <button type="submit"
                        class="rounded-xl bg-indigo-600 hover:bg-indigo-500 px-5 py-3 text-white font-semibold transition">
                    Simpan Barang
                </button>

            </div>

        </form>

    </div>

</div>

{{-- Filter kategori berdasarkan unit bisnis --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const businessUnit = document.getElementById('business_unit_id');
    const category = document.getElementById('inventory_category_id');

    function filterCategories() {
        const selectedUnit = businessUnit.value;

        Array.from(category.options).forEach(option => {

            if (!option.value) return;

            option.hidden = option.dataset.businessUnit !== selectedUnit;

            if (option.hidden && option.selected) {
                category.value = '';
            }
        });
    }

    businessUnit.addEventListener('change', filterCategories);

    filterCategories();
});
</script>
@endsection
