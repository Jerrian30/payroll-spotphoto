
@extends('layouts.app')

@section('content')
<div class="max-w-3xl space-y-6">

    {{-- Header --}}
    <div>
        <a href="{{ route('inventory.categories.index') }}"
           class="text-sm text-indigo-400 hover:text-indigo-300">
            ← Kembali ke Kategori Barang
        </a>

        <h1 class="text-2xl font-bold text-white mt-3">
            Tambah Kategori Barang
        </h1>

        <p class="text-sm text-gray-400 mt-1">
            Buat kategori baru untuk mengelompokkan persediaan barang.
        </p>
    </div>

    {{-- Form --}}
    <div class="rounded-2xl border border-white/10 bg-gray-900 p-6">

        <form action="{{ route('inventory.categories.store') }}"
              method="POST"
              class="space-y-5">

            @csrf

            {{-- Unit Bisnis --}}
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">
                    Unit Bisnis <span class="text-red-400">*</span>
                </label>

                <select name="business_unit_id"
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

            {{-- Nama Kategori --}}
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">
                    Nama Kategori <span class="text-red-400">*</span>
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       required
                       maxlength="255"
                       placeholder="Contoh: Bahan Baku Minuman"
                       class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white placeholder-gray-500 focus:border-indigo-500 focus:outline-none">

                @error('name')
                    <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">
                    Deskripsi
                </label>

                <textarea name="description"
                          rows="4"
                          placeholder="Tambahkan keterangan kategori jika diperlukan..."
                          class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white placeholder-gray-500 focus:border-indigo-500 focus:outline-none">{{ old('description') }}</textarea>

                @error('description')
                    <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t border-white/10">

                <a href="{{ route('inventory.categories.index') }}"
                   class="text-center rounded-xl border border-gray-700 px-5 py-3 text-gray-300 hover:bg-gray-800 transition">
                    Batal
                </a>

                <button type="submit"
                        class="rounded-xl bg-indigo-600 hover:bg-indigo-500 px-5 py-3 text-white font-semibold transition">
                    Simpan Kategori
                </button>

            </div>

        </form>

    </div>

</div>
@endsection
