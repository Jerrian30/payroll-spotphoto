
@extends('layouts.app')

@section('title', 'Tambah Unit Bisnis - SpotPhoto Payroll')
@section('page-heading', 'Tambah Unit Bisnis')

@section('content')

<div class="max-w-3xl mx-auto space-y-6">

    <!-- HEADER -->
    <div>
        <h1 class="text-2xl font-bold text-white">
            Tambah Unit Bisnis
        </h1>
        <p class="text-sm text-slate-400 mt-1">
            Tambahkan unit bisnis baru ke dalam sistem payroll.
        </p>
    </div>

    <!-- FORM -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 md:p-8">

        <form action="{{ route('business-units.store') }}" method="POST">
            @csrf

            <div class="space-y-6">

                <!-- NAMA UNIT -->
                <div>
                    <label class="block text-sm text-slate-300 mb-2">
                        Nama Unit Bisnis <span class="text-red-400">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: SpotPhoto 3"
                        required
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">

                    @error('name')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- KODE UNIT -->
                <div>
                    <label class="block text-sm text-slate-300 mb-2">
                        Kode Unit <span class="text-red-400">*</span>
                    </label>

                    <input
                        type="text"
                        name="code"
                        value="{{ old('code') }}"
                        placeholder="Contoh: SP3"
                        maxlength="20"
                        required
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 uppercase focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">

                    @error('code')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror

                    <p class="text-xs text-slate-500 mt-2">
                        Gunakan kode unik untuk setiap unit bisnis.
                    </p>
                </div>

                <!-- INFORMASI -->
                <div class="bg-slate-800/60 border border-slate-700 rounded-xl p-4">
                    <p class="text-sm text-slate-300 font-medium">
                        Informasi
                    </p>
                    <p class="text-xs text-slate-400 mt-1">
                        Unit bisnis yang baru ditambahkan akan otomatis memiliki status Aktif.
                    </p>
                </div>

                <!-- ACTION -->
                <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t border-slate-800">

                    <a href="{{ route('business-units.index') }}"
                       class="px-5 py-3 rounded-xl border border-slate-700 text-slate-300 text-center hover:bg-slate-800">
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold">
                        Simpan Unit Bisnis
                    </button>

                </div>

            </div>
        </form>

    </div>

</div>

@endsection
