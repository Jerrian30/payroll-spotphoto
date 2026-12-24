
@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Detail Jabatan</h1>
            <p class="text-sm text-slate-400 mt-1">
                Informasi lengkap jabatan.
            </p>
        </div>

        <a href="{{ route('positions.index') }}"
           class="px-4 py-2 rounded-lg border border-slate-600 text-slate-300 hover:bg-slate-700">
            Kembali
        </a>
    </div>

    <div class="bg-slate-800 border border-slate-700 rounded-xl p-6 space-y-6">

        <div>
            <p class="text-sm text-slate-400 mb-1">Nama Jabatan</p>
            <h2 class="text-2xl font-semibold text-white">
                {{ $position->name }}
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="bg-slate-900 rounded-lg p-4">
                <p class="text-sm text-slate-400 mb-2">Jumlah Karyawan</p>
                <p class="text-2xl font-bold text-white">
                    {{ $position->employees_count }}
                </p>
                <p class="text-xs text-slate-500 mt-1">
                    Karyawan terdaftar pada jabatan ini
                </p>
            </div>

            <div class="bg-slate-900 rounded-lg p-4">
                <p class="text-sm text-slate-400 mb-2">Status Jabatan</p>

                @if($position->is_active)
                    <span class="inline-flex px-3 py-1 rounded-full text-sm bg-emerald-500/10 text-emerald-400">
                        Aktif
                    </span>
                @else
                    <span class="inline-flex px-3 py-1 rounded-full text-sm bg-red-500/10 text-red-400">
                        Nonaktif
                    </span>
                @endif
            </div>

        </div>

        <div>
            <p class="text-sm text-slate-400 mb-2">Deskripsi Jabatan</p>
            <div class="bg-slate-900 rounded-lg p-4 text-slate-200 min-h-20">
                {{ $position->description ?: 'Belum ada deskripsi jabatan.' }}
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4 border-t border-slate-700">
            <div>
                <p class="text-xs text-slate-500">Dibuat pada</p>
                <p class="text-sm text-slate-300 mt-1">
                    {{ $position->created_at?->format('d-m-Y H:i') ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Terakhir diperbarui</p>
                <p class="text-sm text-slate-300 mt-1">
                    {{ $position->updated_at?->format('d-m-Y H:i') ?? '-' }}
                </p>
            </div>
        </div>

        <div class="flex justify-end pt-4 border-t border-slate-700">
            <a href="{{ route('positions.edit', $position->id) }}"
               class="px-5 py-2.5 rounded-lg bg-blue-600 text-white hover:bg-blue-500">
                Edit Jabatan
            </a>
        </div>

    </div>
</div>
@endsection
