
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Kategori Barang</h1>
            <p class="text-sm text-gray-400 mt-1">
                Kelola pengelompokan barang persediaan setiap unit bisnis.
            </p>
        </div>

        <a href="{{ route('inventory.categories.create') }}"
           class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold transition">
            + Tambah Kategori
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-500/30 bg-green-500/10 px-4 py-3 text-green-300">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-red-300">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-red-300">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Summary --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        <div class="rounded-2xl border border-white/10 bg-gray-900 p-5">
            <p class="text-sm text-gray-400">Total Kategori Ditampilkan</p>
            <h2 class="text-3xl font-bold text-white mt-2">
                {{ $categories->total() }}
            </h2>
        </div>

        <div class="rounded-2xl border border-white/10 bg-gray-900 p-5">
            <p class="text-sm text-gray-400">Halaman Saat Ini</p>
            <h2 class="text-3xl font-bold text-white mt-2">
                {{ $categories->currentPage() }}
            </h2>
        </div>

    </div>

    {{-- Filter --}}
    <div class="rounded-2xl border border-white/10 bg-gray-900 p-5">

        <form method="GET"
              action="{{ route('inventory.categories.index') }}"
              class="grid grid-cols-1 md:grid-cols-3 gap-3">

            <select name="business_unit_id"
                    class="rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                <option value="">Semua Unit Bisnis</option>

                @foreach($businessUnits as $unit)
                    <option value="{{ $unit->id }}"
                        @selected(request('business_unit_id') == $unit->id)>
                        {{ $unit->name }}
                    </option>
                @endforeach

            </select>

            <div class="flex gap-2 md:col-span-2">

                <button type="submit"
                        class="flex-1 rounded-xl bg-indigo-600 hover:bg-indigo-500 px-4 py-3 text-white font-semibold">
                    Filter
                </button>

                <a href="{{ route('inventory.categories.index') }}"
                   class="rounded-xl border border-gray-700 px-4 py-3 text-gray-300 hover:bg-gray-800">
                    Reset
                </a>

            </div>

        </form>

    </div>

    {{-- Tabel --}}
    <div class="rounded-2xl border border-white/10 bg-gray-900 overflow-hidden">

        <div class="p-5 border-b border-white/10">
            <h2 class="text-lg font-semibold text-white">
                Daftar Kategori Barang
            </h2>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left whitespace-nowrap">

                <thead class="bg-gray-800 text-gray-400 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Nama Kategori</th>
                        <th class="px-5 py-4">Unit Bisnis</th>
                        <th class="px-5 py-4">Deskripsi</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-white/5 text-gray-300">

                    @forelse($categories as $category)

                        <tr class="hover:bg-gray-800/70 transition">

                            <td class="px-5 py-4">
                                {{ $categories->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-white">
                                {{ $category->name }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $category->businessUnit->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4 whitespace-normal min-w-48">
                                {{ $category->description ?: '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-3">

                                    <a href="{{ route('inventory.categories.edit', $category) }}"
                                       class="text-amber-400 hover:text-amber-300">
                                        Edit
                                    </a>

                                    <form action="{{ route('inventory.categories.destroy', $category) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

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
                            <td colspan="5"
                                class="px-5 py-12 text-center text-gray-500">
                                Belum ada kategori barang.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="p-5 border-t border-white/10">
            {{ $categories->links() }}
        </div>

    </div>

</div>
@endsection
