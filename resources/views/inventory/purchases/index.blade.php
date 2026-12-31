
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Barang Masuk</h1>
            <p class="text-sm text-gray-400 mt-1">
                Riwayat pembelian dan penerimaan barang persediaan.
            </p>
        </div>

        <a href="{{ route('inventory.purchases.create') }}"
           class="inline-flex justify-center rounded-xl bg-indigo-600 hover:bg-indigo-500 px-5 py-3 text-sm font-semibold text-white">
            + Catat Barang Masuk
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
              action="{{ route('inventory.purchases.index') }}"
              class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label class="block text-xs font-medium text-gray-400 mb-2">
                    Cari Transaksi
                </label>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Kode, nomor nota, supplier..."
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
                    Status Transaksi
                </label>
                <select name="status"
                        class="w-full rounded-xl border border-gray-700 bg-gray-800 px-3 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">

                    <option value="">Semua Status</option>
                    <option value="draft" @selected(request('status') === 'draft')>
                        Draft
                    </option>
                    <option value="posted" @selected(request('status') === 'posted')>
                        Selesai / Posted
                    </option>

                </select>
            </div>

            <div class="md:col-span-3 flex gap-2">
                <button type="submit"
                        class="rounded-xl bg-indigo-600 hover:bg-indigo-500 px-5 py-2.5 text-sm font-semibold text-white">
                    Terapkan Filter
                </button>

                <a href="{{ route('inventory.purchases.index') }}"
                   class="rounded-xl border border-gray-700 hover:bg-gray-800 px-5 py-2.5 text-sm text-gray-300">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- Tabel --}}
    <div class="rounded-2xl border border-white/10 bg-gray-900 overflow-hidden">

        <div class="p-5 border-b border-white/10">
            <h2 class="font-semibold text-white">Riwayat Barang Masuk</h2>
            <p class="text-xs text-gray-400 mt-1">
                Total {{ $purchases->total() }} transaksi.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-800/70 text-gray-400">
                    <tr>
                        <th class="px-5 py-4 font-medium">No.</th>
                        <th class="px-5 py-4 font-medium">Kode Pembelian</th>
                        <th class="px-5 py-4 font-medium">Tanggal</th>
                        <th class="px-5 py-4 font-medium">Supplier</th>
                        <th class="px-5 py-4 font-medium">Unit Bisnis</th>
                        <th class="px-5 py-4 font-medium">Jumlah Item</th>
                        <th class="px-5 py-4 font-medium">Total Pembelian</th>
                        <th class="px-5 py-4 font-medium">Status</th>
                        <th class="px-5 py-4 font-medium text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-white/5 text-gray-300">

                    @forelse($purchases as $index => $purchase)
                        <tr class="hover:bg-white/[0.03]">

                            <td class="px-5 py-4">
                                {{ $purchases->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-mono text-xs text-indigo-300">
                                    {{ $purchase->purchase_code }}
                                </span>

                                @if($purchase->invoice_number)
                                    <p class="text-xs text-gray-500 mt-1">
                                        Nota: {{ $purchase->invoice_number }}
                                    </p>
                                @endif
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ $purchase->purchase_date->format('d/m/Y') }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $purchase->supplier->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $purchase->businessUnit->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                {{ $purchase->items->count() }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap font-semibold text-white">
                                Rp {{ number_format((float) $purchase->total_amount, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                @if($purchase->status === 'posted')
                                    <span class="rounded-full bg-green-500/10 px-3 py-1 text-xs text-green-400">
                                        Posted
                                    </span>
                                @else
                                    <span class="rounded-full bg-yellow-500/10 px-3 py-1 text-xs text-yellow-400">
                                        Draft
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-end items-center gap-3">

                                    <a href="{{ route('inventory.purchases.show', $purchase) }}"
                                       class="text-indigo-400 hover:text-indigo-300">
                                        Detail
                                    </a>

                                    @if($purchase->status === 'draft')
                                        <form action="{{ route('inventory.purchases.destroy', $purchase) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus draft pembelian ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-red-400 hover:text-red-300">
                                                Hapus
                                            </button>

                                        </form>
                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-12 text-center text-gray-500">
                                Belum ada transaksi barang masuk.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

        @if($purchases->hasPages())
            <div class="border-t border-white/10 p-5">
                {{ $purchases->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
