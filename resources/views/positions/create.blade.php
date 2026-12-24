
@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Tambah Jabatan</h1>
            <p class="text-sm text-slate-400 mt-1">
                Tambahkan jabatan baru untuk karyawan.
            </p>
        </div>

        <a href="{{ route('positions.index') }}"
           class="px-4 py-2 rounded-lg border border-slate-600 text-slate-300 hover:bg-slate-700">
            Kembali
        </a>
    </div>

    <div class="bg-slate-800 border border-slate-700 rounded-xl p-6">
        <form action="{{ route('positions.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-200 mb-2">
                    Nama Jabatan <span class="text-red-400">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Supervisor"
                    required
                    class="w-full rounded-lg bg-slate-900 border border-slate-600 text-white placeholder-slate-500 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >

                @error('name')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-200 mb-2">
                    Deskripsi Jabatan
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="Tuliskan deskripsi atau tanggung jawab jabatan..."
                    class="w-full rounded-lg bg-slate-900 border border-slate-600 text-white placeholder-slate-500 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >{{ old('description') }}</textarea>

                @error('description')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-slate-700">
                <a href="{{ route('positions.index') }}"
                   class="px-5 py-2.5 rounded-lg border border-slate-600 text-slate-300 hover:bg-slate-700">
                    Batal
                </a>

                <button
                    type="submit"
                    class="px-5 py-2.5 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-500">
                    Simpan Jabatan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
