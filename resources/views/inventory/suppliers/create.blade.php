
@extends('layouts.app')

@section('content')
<div class="max-w-3xl space-y-6">

    {{-- Header --}}
    <div>
        <a href="{{ route('inventory.suppliers.index') }}"
           class="text-sm text-indigo-400 hover:text-indigo-300">
            ← Kembali ke Data Supplier
        </a>

        <h1 class="text-2xl font-bold text-white mt-3">
            Tambah Supplier
        </h1>

        <p class="text-sm text-gray-400 mt-1">
            Masukkan informasi pemasok barang.
        </p>
    </div>

    {{-- Form --}}
    <div class="rounded-2xl border border-white/10 bg-gray-900 p-6">

        <form action="{{ route('inventory.suppliers.store') }}"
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

            {{-- Nama Supplier --}}
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">
                    Nama Supplier <span class="text-red-400">*</span>
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       required
                       maxlength="255"
                       placeholder="Contoh: Toko Sumber Makmur"
                       class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                @error('name')
                    <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Kontak --}}
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">
                    Nama Kontak
                </label>

                <input type="text"
                       name="contact_person"
                       value="{{ old('contact_person') }}"
                       maxlength="255"
                       placeholder="Nama orang yang bisa dihubungi"
                       class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                @error('contact_person')
                    <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Telepon dan Email --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Nomor Telepon
                    </label>

                    <input type="text"
                           name="phone"
                           value="{{ old('phone') }}"
                           maxlength="30"
                           placeholder="08xxxxxxxxxx"
                           class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                    @error('phone')
                        <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           maxlength="255"
                           placeholder="supplier@email.com"
                           class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                    @error('email')
                        <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Alamat --}}
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">
                    Alamat
                </label>

                <textarea name="address"
                          rows="3"
                          placeholder="Alamat supplier..."
                          class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">{{ old('address') }}</textarea>

                @error('address')
                    <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Catatan --}}
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">
                    Catatan
                </label>

                <textarea name="notes"
                          rows="3"
                          placeholder="Catatan tambahan tentang supplier..."
                          class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">{{ old('notes') }}</textarea>

                @error('notes')
                    <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t border-white/10">

                <a href="{{ route('inventory.suppliers.index') }}"
                   class="text-center rounded-xl border border-gray-700 px-5 py-3 text-gray-300 hover:bg-gray-800 transition">
                    Batal
                </a>

                <button type="submit"
                        class="rounded-xl bg-indigo-600 hover:bg-indigo-500 px-5 py-3 text-white font-semibold transition">
                    Simpan Supplier
                </button>

            </div>

        </form>

    </div>

</div>
@endsection
