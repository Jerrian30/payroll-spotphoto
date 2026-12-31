
@extends('layouts.app')

@section('content')
<div class="max-w-5xl space-y-6">

    {{-- Header --}}
    <div>
        <a href="{{ route('inventory.purchases.index') }}"
           class="text-sm text-indigo-400 hover:text-indigo-300">
            ← Kembali ke Barang Masuk
        </a>

        <h1 class="text-2xl font-bold text-white mt-3">
            Catat Barang Masuk
        </h1>

        <p class="text-sm text-gray-400 mt-1">
            Catat pembelian barang dari supplier.
        </p>
    </div>

    <form action="{{ route('inventory.purchases.store') }}"
          method="POST"
          id="purchaseForm"
          class="space-y-6">

        @csrf

        {{-- Informasi Pembelian --}}
        <div class="rounded-2xl border border-white/10 bg-gray-900 p-6 space-y-5">

            <h2 class="font-semibold text-white text-lg">
                Informasi Pembelian
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Unit Bisnis --}}
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Unit Bisnis <span class="text-red-400">*</span>
                    </label>

                    <select name="business_unit_id"
                            id="business_unit_id"
                            required
                            class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white">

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

                {{-- Supplier --}}
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Supplier <span class="text-red-400">*</span>
                    </label>

                    <select name="supplier_id"
                            id="supplier_id"
                            required
                            class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white">

                        <option value="">Pilih Supplier</option>

                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}"
                                    data-business-unit="{{ $supplier->business_unit_id }}"
                                    @selected(old('supplier_id') == $supplier->id)>
                                {{ $supplier->name }} — {{ $supplier->businessUnit->name }}
                            </option>
                        @endforeach

                    </select>

                    @error('supplier_id')
                        <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tanggal --}}
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Tanggal Pembelian <span class="text-red-400">*</span>
                    </label>

                    <input type="date"
                           name="purchase_date"
                           value="{{ old('purchase_date', date('Y-m-d')) }}"
                           required
                           class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white">

                    @error('purchase_date')
                        <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nomor Nota --}}
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Nomor Nota / Invoice
                    </label>

                    <input type="text"
                           name="invoice_number"
                           value="{{ old('invoice_number') }}"
                           placeholder="Nomor nota pembelian"
                           class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white">

                    @error('invoice_number')
                        <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Catatan --}}
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">
                    Catatan
                </label>

                <textarea name="notes"
                          rows="2"
                          class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white"
                          placeholder="Catatan pembelian...">{{ old('notes') }}</textarea>
            </div>

        </div>

        {{-- Daftar Barang --}}
        <div class="rounded-2xl border border-white/10 bg-gray-900 p-6 space-y-5">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="font-semibold text-white text-lg">
                        Rincian Barang
                    </h2>
                    <p class="text-xs text-gray-400 mt-1">
                        Tambahkan semua barang dalam nota pembelian.
                    </p>
                </div>

                <button type="button"
                        id="addItem"
                        class="rounded-xl bg-indigo-600 hover:bg-indigo-500 px-4 py-2.5 text-sm font-semibold text-white">
                    + Tambah Barang
                </button>
            </div>

            <div id="itemContainer" class="space-y-4"></div>

            @error('items')
                <p class="text-sm text-red-400">{{ $message }}</p>
            @enderror

        </div>

        {{-- Total --}}
        <div class="rounded-2xl border border-indigo-500/30 bg-indigo-500/10 p-6">
            <div class="flex items-center justify-between">
                <span class="text-gray-300 font-medium">
                    Total Pembelian
                </span>

                <span id="grandTotal"
                      class="text-2xl font-bold text-white">
                    Rp 0
                </span>
            </div>

            <p class="text-xs text-gray-400 mt-2">
                Total dihitung otomatis dari seluruh rincian barang.
            </p>
        </div>

        {{-- Tombol --}}
        <div class="flex flex-col sm:flex-row justify-end gap-3">

            <a href="{{ route('inventory.purchases.index') }}"
               class="text-center rounded-xl border border-gray-700 px-5 py-3 text-gray-300 hover:bg-gray-800">
                Batal
            </a>

            <button type="submit"
                    class="rounded-xl bg-indigo-600 hover:bg-indigo-500 px-6 py-3 text-white font-semibold">
                Simpan sebagai Draft
            </button>

        </div>

    </form>

</div>

{{-- Template barang --}}
<template id="itemTemplate">
    <div class="item-row rounded-xl border border-white/10 bg-gray-800/70 p-4 space-y-4">

        <div class="flex items-center justify-between">
            <span class="item-number text-sm font-semibold text-indigo-300">
                Barang
            </span>

            <button type="button"
                    class="remove-item text-sm text-red-400 hover:text-red-300">
                Hapus
            </button>
        </div>

        <div>
            <label class="block text-xs text-gray-400 mb-2">
                Nama Barang
            </label>

            <select class="item-select w-full rounded-xl border border-gray-700 bg-gray-900 px-3 py-3 text-sm text-white">
                <option value="">Pilih Barang</option>

                @foreach($items as $item)
                    <option value="{{ $item->id }}"
                            data-business-unit="{{ $item->business_unit_id }}">
                        {{ $item->name }} ({{ $item->unit }})
                    </option>
                @endforeach

            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label class="block text-xs text-gray-400 mb-2">
                    Kuantitas
                </label>

                <input type="number"
                       min="0.001"
                       step="0.001"
                       placeholder="0"
                       class="item-quantity w-full rounded-xl border border-gray-700 bg-gray-900 px-3 py-3 text-sm text-white">
            </div>

            <div>
                <label class="block text-xs text-gray-400 mb-2">
                    Harga Satuan (Rp)
                </label>

                <input type="number"
                       min="0"
                       step="0.01"
                       placeholder="0"
                       class="item-price w-full rounded-xl border border-gray-700 bg-gray-900 px-3 py-3 text-sm text-white">
            </div>

            <div>
                <label class="block text-xs text-gray-400 mb-2">
                    Subtotal
                </label>

                <div class="item-subtotal rounded-xl border border-gray-700 bg-gray-900 px-3 py-3 text-sm font-semibold text-white">
                    Rp 0
                </div>
            </div>

        </div>

    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById('itemContainer');
    const template = document.getElementById('itemTemplate');
    const addButton = document.getElementById('addItem');
    const businessUnit = document.getElementById('business_unit_id');
    const supplier = document.getElementById('supplier_id');
    const grandTotal = document.getElementById('grandTotal');

    let itemIndex = 0;

    const oldItems = @json(old('items', []));

    function formatRupiah(value) {
        return 'Rp ' + Number(value || 0).toLocaleString('id-ID', {
            maximumFractionDigits: 2
        });
    }

    function filterSuppliers() {
        const unitId = businessUnit.value;

        Array.from(supplier.options).forEach(option => {
            if (!option.value) return;

            option.hidden = option.dataset.businessUnit !== unitId;
        });

        if (supplier.selectedOptions[0]?.hidden) {
            supplier.value = '';
        }
    }

    function filterItems(row) {
        const unitId = businessUnit.value;
        const select = row.querySelector('.item-select');

        Array.from(select.options).forEach(option => {
            if (!option.value) return;

            option.hidden = option.dataset.businessUnit !== unitId;
        });

        if (select.selectedOptions[0]?.hidden) {
            select.value = '';
        }
    }

    function calculateRow(row) {
        const quantity = Number(row.querySelector('.item-quantity').value) || 0;
        const price = Number(row.querySelector('.item-price').value) || 0;

        const subtotal = quantity * price;

        row.querySelector('.item-subtotal').textContent = formatRupiah(subtotal);

        calculateGrandTotal();
    }

    function calculateGrandTotal() {
        let total = 0;

        container.querySelectorAll('.item-row').forEach(row => {
            const quantity = Number(row.querySelector('.item-quantity').value) || 0;
            const price = Number(row.querySelector('.item-price').value) || 0;

            total += quantity * price;
        });

        grandTotal.textContent = formatRupiah(total);
    }

    function updateItemNumbers() {
        container.querySelectorAll('.item-row').forEach((row, index) => {
            row.querySelector('.item-number').textContent = 'Barang ' + (index + 1);
        });
    }

    function addItem(data = {}) {
        const fragment = template.content.cloneNode(true);
        const row = fragment.querySelector('.item-row');

        const select = row.querySelector('.item-select');
        const quantity = row.querySelector('.item-quantity');
        const price = row.querySelector('.item-price');

        select.name = `items[${itemIndex}][inventory_item_id]`;
        quantity.name = `items[${itemIndex}][quantity]`;
        price.name = `items[${itemIndex}][unit_price]`;

        if (data.inventory_item_id) select.value = data.inventory_item_id;
        if (data.quantity) quantity.value = data.quantity;
        if (data.unit_price !== undefined) price.value = data.unit_price;

        filterItems(row);

        row.querySelector('.remove-item').addEventListener('click', function () {
            row.remove();
            updateItemNumbers();
            calculateGrandTotal();
        });

        quantity.addEventListener('input', () => calculateRow(row));
        price.addEventListener('input', () => calculateRow(row));

        container.appendChild(row);

        itemIndex++;

        calculateRow(row);
        updateItemNumbers();
    }

    addButton.addEventListener('click', () => addItem());

    businessUnit.addEventListener('change', function () {
        filterSuppliers();

        container.querySelectorAll('.item-row').forEach(row => {
            filterItems(row);
        });
    });

    filterSuppliers();

    if (oldItems.length) {
        oldItems.forEach(item => addItem(item));
    } else {
        addItem();
    }

});
</script>
@endsection
