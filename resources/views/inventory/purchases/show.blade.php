
@extends('layouts.app')

@section('content')
<div class="max-w-5xl space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <a href="{{ route('inventory.purchases.index') }}"
               class="text-sm text-indigo-400 hover:text-indigo-300">
                ← Kembali ke Barang Masuk
            </a>

            <h1 class="text-2xl font-bold text-white mt-3">
                Detail Barang Masuk
            </h1>

            <p class="text-sm text-gray-400 mt-1 font-mono">
                {{ $purchase->purchase_code }}
            </p>
        </div>

        @if($purchase->status === 'posted')
            <span class="rounded-full bg-green-500/10 px-4 py-2 text-sm font-medium text-green-400">
                Transaksi Posted
            </span>
        @else
            <span class="rounded-full bg-yellow-500/10 px-4 py-2 text-sm font-medium text-yellow-400">
                Draft
            </span>
        @endif

    </div>

    {{-- Informasi Pembelian --}}
    <div class="rounded-2xl border border-white/10 bg-gray-900 p-6">

        <h2 class="text-lg font-semibold text-white mb-5">
            Informasi Pembelian
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <p class="text-xs text-gray-500 mb-1">Kode Pembelian</p>
                <p class="text-sm font-semibold text-indigo-300 font-mono">
                    {{ $purchase->purchase_code }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500 mb-1">Tanggal Pembelian</p>
                <p class="text-sm text-white">
                    {{ $purchase->purchase_date->format('d/m/Y') }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500 mb-1">Unit Bisnis</p>
                <p class="text-sm text-white">
                    {{ $purchase->businessUnit->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500 mb-1">Supplier</p>
                <p class="text-sm text-white">
                    {{ $purchase->supplier->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500 mb-1">Nomor Nota / Invoice</p>
                <p class="text-sm text-white">
                    {{ $purchase->invoice_number ?: '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500 mb-1">Status</p>
                <p class="text-sm text-white">
                    {{ strtoupper($purchase->status) }}
                </p>
            </div>

        </div>

        @if($purchase->notes)
            <div class="mt-6 border-t border-white/10 pt-5">
                <p class="text-xs text-gray-500 mb-2">Catatan</p>
                <p class="text-sm text-gray-300 whitespace-pre-line">
                    {{ $purchase->notes }}
                </p>
            </div>
        @endif

    </div>

    {{-- Rincian Barang --}}
    <div class="rounded-2xl border border-white/10 bg-gray-900 overflow-hidden">

        <div class="p-5 border-b border-white/10">
            <h2 class="font-semibold text-white">
                Rincian Barang
            </h2>
            <p class="text-xs text-gray-400 mt-1">
                {{ $purchase->items->count() }} jenis barang.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-800/70 text-gray-400">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Nama Barang</th>
                        <th class="px-5 py-4 text-right">Kuantitas</th>
                        <th class="px-5 py-4">Satuan</th>
                        <th class="px-5 py-4 text-right">Harga Satuan</th>
                        <th class="px-5 py-4 text-right">Subtotal</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-white/5 text-gray-300">

                    @foreach($purchase->items as $index => $row)
                        <tr>
                            <td class="px-5 py-4">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-5 py-4 font-medium text-white">
                                {{ $row->item->name ?? 'Barang tidak ditemukan' }}
                            </td>

                            <td class="px-5 py-4 text-right">
                                {{ number_format((float) $row->quantity, 3, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $row->item->unit ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                Rp {{ number_format((float) $row->unit_price, 2, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-right whitespace-nowrap font-semibold text-white">
                                Rp {{ number_format((float) $row->subtotal, 2, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach

                </tbody>

                <tfoot class="bg-gray-800/50">
                    <tr>
                        <td colspan="5"
                            class="px-5 py-5 text-right font-semibold text-gray-300">
                            Total Pembelian
                        </td>

                        <td class="px-5 py-5 text-right text-lg font-bold text-white whitespace-nowrap">
                            Rp {{ number_format((float) $purchase->total_amount, 2, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>

            </table>
        </div>

    </div>

    {{-- Aksi --}}
    <div class="flex flex-col sm:flex-row justify-between gap-3">

        <a href="{{ route('inventory.purchases.index') }}"
           class="text-center rounded-xl border border-gray-700 px-5 py-3 text-gray-300 hover:bg-gray-800">
            Kembali
        </a>

        @if($purchase->status === 'draft')
            <div class="text-sm text-yellow-400 self-center">
                Stok belum bertambah karena transaksi masih draft.
            </div>
        @else
            <div class="text-sm text-green-400 self-center">
                Stok telah diperbarui melalui transaksi ini.
            </div>
        @endif

    </div>

</div>
@endsection
