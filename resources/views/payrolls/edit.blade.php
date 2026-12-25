
@extends('layouts.app')

@section('content')

@php
    $formItems = old('items', $payroll->items->map(function ($item) {
        return [
            'type' => $item->type,
            'name' => $item->name,
            'amount' => $item->amount,
        ];
    })->values()->all());
@endphp

<div class="max-w-7xl mx-auto space-y-6">

    {{-- ALERT --}}
    @if (session('success'))
        <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400">
            {{ session('success') }}
        </div>
    @endif

    @if (session('duplicate_payroll'))
        <div class="p-4 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-400">
            <strong>Payroll Sudah Ada!</strong>
            <p class="mt-1 text-sm">{{ session('duplicate_payroll') }}</p>
        </div>
    @endif

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">
                Edit Slip Gaji
            </h1>
            <p class="text-sm text-slate-400 mt-1">
                Perbarui data penggajian karyawan SpotPhoto.
            </p>
        </div>

        <a href="{{ route('payrolls.index') }}"
           class="px-4 py-2 rounded-lg bg-slate-700 text-white hover:bg-slate-600">
            Kembali
        </a>
    </div>

    {{-- FORM --}}
    <form id="payrollForm"
          action="{{ route('payrolls.update', $payroll->id) }}"
          method="POST"
          class="space-y-6">

        @csrf
        @method('PUT')

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="bg-rose-900/30 border border-rose-700 rounded-xl p-4">
                <p class="font-semibold text-rose-300 mb-2">
                    Terdapat kesalahan:
                </p>

                <ul class="list-disc list-inside text-sm text-rose-200 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- INFORMASI KARYAWAN --}}
        <section class="bg-slate-800 border border-slate-700 rounded-xl p-6">

            <h2 class="text-lg font-semibold text-white mb-5">
                Informasi Karyawan
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                <div>
                    <label class="block text-sm text-slate-300 mb-2">
                        Karyawan
                    </label>

                    <select id="employee_id"
                            name="employee_id"
                            required
                            class="field">

                        <option value="">Pilih Karyawan</option>

                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}"
                                data-weekday="{{ $employee->weekday_rate }}"
                                data-weekend="{{ $employee->weekend_rate }}"
                                {{ old('employee_id', $payroll->employee_id) == $employee->id ? 'selected' : '' }}>

                                {{ $employee->name }} -
                                {{ $employee->businessUnit->name ?? '-' }}

                            </option>
                        @endforeach

                    </select>
                </div>

                <div>
                    <label class="block text-sm text-slate-300 mb-2">
                        Bulan
                    </label>

                    <select id="period_month"
                            name="period_month"
                            required
                            class="field">

                        <option value="">Pilih Bulan</option>

                        @foreach(range(1, 12) as $month)
                            <option value="{{ $month }}"
                                {{ old('period_month', $payroll->period_month) == $month ? 'selected' : '' }}>

                                {{ \Carbon\Carbon::create()->month($month)->translatedFormat('F') }}

                            </option>
                        @endforeach

                    </select>
                </div>

                <div>
                    <label class="block text-sm text-slate-300 mb-2">
                        Tahun
                    </label>

                    <input type="number"
                           id="period_year"
                           name="period_year"
                           value="{{ old('period_year', $payroll->period_year) }}"
                           min="2020"
                           max="2100"
                           required
                           class="field">
                </div>


<div>
    <label class="block text-sm text-slate-300 mb-2">
        Total Menit Keterlambatan
    </label>

    <input
        type="number"
        name="late_minutes"
        min="0"
        value="{{ old('late_minutes', $payroll->late_minutes ?? 0) }}"
        required
        class="field"
        placeholder="Contoh: 45"
    >

    <p class="text-xs text-slate-400 mt-1">
        Total akumulasi keterlambatan selama satu bulan.
    </p>
</div>


            </div>
        </section>

        {{-- GAJI POKOK --}}
        <section class="bg-slate-800 border border-slate-700 rounded-xl p-6">

            <h2 class="text-lg font-semibold text-white mb-5">
                Gaji Pokok
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- WEEKDAY --}}
                <div class="space-y-4">

                    <h3 class="font-semibold text-blue-400">
                        Weekday (Senin–Jumat)
                    </h3>

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">
                            Total Hari
                        </label>

                        <input id="weekday_total_days"
                               readonly
                               value="{{ $payroll->weekday_total_days }}"
                               class="field">
                    </div>

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">
                            Tidak Masuk
                        </label>

                        <input type="number"
                               id="weekday_holidays"
                               name="weekday_holidays"
                               min="0"
                               value="{{ old('weekday_holidays', $payroll->weekday_holidays) }}"
                               required
                               class="field">
                    </div>

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">
                            Tarif per Hari
                        </label>

                        <input type="text"
                               id="weekday_rate"
                               readonly
                               class="field">
                    </div>

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">
                            Hari Dibayar
                        </label>

                        <input id="weekday_paid_days"
                               readonly
                               value="{{ $payroll->weekday_paid_days }}"
                               class="field">
                    </div>

                    <div class="bg-slate-900 rounded-lg p-4">
                        <p class="text-sm text-slate-400">
                            Total Gaji Weekday
                        </p>

                        <p id="weekday_total"
                           class="text-xl font-bold text-white">
                            Rp0
                        </p>
                    </div>

                </div>

                {{-- WEEKEND --}}
                <div class="space-y-4">

                    <h3 class="font-semibold text-emerald-400">
                        Weekend (Sabtu–Minggu)
                    </h3>

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">
                            Total Hari
                        </label>

                        <input id="weekend_total_days"
                               readonly
                               value="{{ $payroll->weekend_total_days }}"
                               class="field">
                    </div>

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">
                            Tidak Masuk
                        </label>

                        <input type="number"
                               id="weekend_holidays"
                               name="weekend_holidays"
                               min="0"
                               value="{{ old('weekend_holidays', $payroll->weekend_holidays) }}"
                               required
                               class="field">
                    </div>

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">
                            Tarif per Hari
                        </label>

                        <input type="text"
                               id="weekend_rate"
                               readonly
                               class="field">
                    </div>

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">
                            Hari Dibayar
                        </label>

                        <input id="weekend_paid_days"
                               readonly
                               value="{{ $payroll->weekend_paid_days }}"
                               class="field">
                    </div>

                    <div class="bg-slate-900 rounded-lg p-4">
                        <p class="text-sm text-slate-400">
                            Total Gaji Weekend
                        </p>

                        <p id="weekend_total"
                           class="text-xl font-bold text-white">
                            Rp0
                        </p>
                    </div>

                </div>

            </div>

            <div class="mt-6 bg-slate-900 rounded-lg p-5">
                <p class="text-sm text-slate-400">
                    Total Gaji Pokok
                </p>

                <p id="basic_total"
                   class="text-3xl font-bold text-emerald-400">
                    Rp0
                </p>
            </div>

        </section>

        {{-- PENDAPATAN TAMBAHAN --}}
        <section class="bg-slate-800 border border-slate-700 rounded-xl p-6">

            <div class="flex items-center justify-between gap-3 mb-5">
                <div>
                    <h2 class="text-lg font-semibold text-white">
                        Pendapatan Tambahan
                    </h2>

                    <p class="text-sm text-slate-400">
                        Lembur, bonus, dan pendapatan lainnya.
                    </p>
                </div>

                <button type="button"
                        id="addEarning"
                        class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-500">
                    + Tambah Pendapatan
                </button>
            </div>

            <div id="earningRows" class="space-y-3"></div>

            <div class="mt-5 text-right">
                <p class="text-sm text-slate-400">
                    Total Pendapatan Tambahan
                </p>

                <p id="earningTotal"
                   class="text-xl font-bold text-emerald-400">
                    Rp0
                </p>
            </div>

        </section>

        {{-- POTONGAN --}}
        <section class="bg-slate-800 border border-slate-700 rounded-xl p-6">

            <div class="flex items-center justify-between gap-3 mb-5">
                <div>
                    <h2 class="text-lg font-semibold text-white">
                        Potongan
                    </h2>

                    <p class="text-sm text-slate-400">
                        Potongan terkait jam kerja dan operasional.
                    </p>
                </div>

                <button type="button"
                        id="addDeduction"
                        class="px-4 py-2 rounded-lg bg-rose-600 text-white text-sm font-medium hover:bg-rose-500">
                    + Tambah Potongan
                </button>
            </div>

            <div id="deductionRows" class="space-y-3"></div>

            <div class="mt-5 text-right">
                <p class="text-sm text-slate-400">
                    Total Potongan
                </p>

                <p id="deductionTotal"
                   class="text-xl font-bold text-rose-400">
                    Rp0
                </p>
            </div>

        </section>

        {{-- SANKSI --}}
        <section class="bg-slate-800 border border-slate-700 rounded-xl p-6">

            <div class="flex items-center justify-between gap-3 mb-5">
                <div>
                    <h2 class="text-lg font-semibold text-white">
                        Sanksi
                    </h2>

                    <p class="text-sm text-slate-400">
                        Sanksi atas pelanggaran SOP dan aturan kerja.
                    </p>
                </div>

                <button type="button"
                        id="addSanction"
                        class="px-4 py-2 rounded-lg bg-amber-600 text-white text-sm font-medium hover:bg-amber-500">
                    + Tambah Sanksi
                </button>
            </div>

            <div id="sanctionRows" class="space-y-3"></div>

            <div class="mt-5 text-right">
                <p class="text-sm text-slate-400">
                    Total Sanksi
                </p>

                <p id="sanctionTotal"
                   class="text-xl font-bold text-amber-400">
                    Rp0
                </p>
            </div>

        </section>

        {{-- RINGKASAN GAJI --}}
        <section class="bg-slate-800 border border-slate-700 rounded-xl p-6">

            <h2 class="text-lg font-semibold text-white mb-5">
                Ringkasan Gaji
            </h2>

            <div class="space-y-4">

                <div class="flex justify-between gap-4 text-slate-300">
                    <span>Gaji Pokok</span>
                    <strong id="summaryBasic">Rp0</strong>
                </div>

                <div class="flex justify-between gap-4 text-slate-300">
                    <span>Pendapatan Tambahan</span>
                    <strong id="summaryEarning">Rp0</strong>
                </div>

                <div class="flex justify-between gap-4 text-slate-300">
                    <span>Pendapatan Kotor</span>
                    <strong id="summaryGross">Rp0</strong>
                </div>

                <div class="flex justify-between gap-4 text-rose-400">
                    <span>Total Potongan</span>
                    <strong id="summaryDeduction">Rp0</strong>
                </div>

                <div class="flex justify-between gap-4 text-amber-400">
                    <span>Total Sanksi</span>
                    <strong id="summarySanction">Rp0</strong>
                </div>

                <div class="border-t border-slate-600 pt-5">
                    <p class="text-sm text-slate-400">
                        GAJI BERSIH
                    </p>

                    <p id="summaryNet"
                       class="text-3xl font-bold text-emerald-400">
                        Rp0
                    </p>
                </div>

                <div class="border-t border-slate-600 pt-5 space-y-4">
                    <div>
                        <label for="advance_amount" class="block text-sm text-slate-300 mb-2">Gaji Sudah Diambil</label>
                        <input type="text" id="advance_amount" name="advance_amount"
                               inputmode="numeric"
                               value="{{ old('advance_amount', $payroll->advance_amount ?? 0) }}"
                               class="field" placeholder="Contoh: 500.000">
                        <p class="text-xs text-slate-400 mt-1">
                            Total gaji yang sudah diterima sebelum pembayaran akhir.
                        </p>
                    </div>
                    <div class="flex justify-between gap-4 text-slate-300">
                        <span>Gaji Sudah Diambil</span>
                        <strong id="summaryAdvance" class="text-amber-400">Rp0</strong>
                    </div>
                    <div class="bg-slate-900 rounded-lg p-5">
                        <p class="text-sm text-slate-400">SISA GAJI YANG HARUS DIBAYARKAN</p>
                        <p id="summaryRemaining" class="text-3xl font-bold text-cyan-400">Rp0</p>
                    </div>
                </div>
            </div>

        </section>

        {{-- TOMBOL FORM --}}
        <div class="flex justify-end gap-3">

            <a href="{{ route('payrolls.index') }}"
               class="px-5 py-3 rounded-lg bg-slate-700 text-white hover:bg-slate-600">
                Batal
            </a>

            <button type="submit"
                    id="submitButton"
                    class="px-6 py-3 rounded-lg bg-blue-600 hover:bg-blue-500 text-white font-semibold">
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

{{-- CSS --}}
<style>
.field {
    width: 100%;
    border-radius: 0.5rem;
    background: #0f172a;
    border: 1px solid #475569;
    color: white;
    padding: 0.75rem;
}

.field:focus {
    outline: none;
    border-color: #10b981;
    box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.15);
}

.field:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>

{{-- JAVASCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const $ = id => document.getElementById(id);

    const rupiah = value =>
        'Rp' + new Intl.NumberFormat('id-ID').format(value || 0);

    const number = value => {
        const parsed = Number(String(value).replace(/\D/g, ''));
        return Number.isFinite(parsed) ? parsed : 0;
    };

    let rowIndex = 0;

    // TARIF SNAPSHOT DARI PAYROLL LAMA
    const originalEmployeeId = @json((int) $payroll->employee_id);

    const originalWeekdayRate = @json((int) $payroll->weekday_rate);

    const originalWeekendRate = @json((int) $payroll->weekend_rate);

    // DATA ITEM LAMA ATAU OLD INPUT
    const existingItems = @json($formItems);

    // MEMBUAT BARIS PENDAPATAN, POTONGAN, DAN SANKSI
    function addRow(type, name = '', amount = '') {

        const containers = {
            earning: 'earningRows',
            deduction: 'deductionRows',
            sanction: 'sanctionRows'
        };

        const container = $(containers[type]);

        if (!container) return;

        const row = document.createElement('div');

        row.className =
            'grid grid-cols-1 md:grid-cols-[1fr_1fr_auto] gap-3 items-center';

        // INPUT NAMA
        const nameInput = document.createElement('input');

        nameInput.type = 'text';
        nameInput.placeholder = 'Nama komponen';
        nameInput.value = name;
        nameInput.name = `items[${rowIndex}][name]`;
        nameInput.className = 'field item-name';
        nameInput.required = true;

        // INPUT TYPE
        const typeInput = document.createElement('input');

        typeInput.type = 'hidden';
        typeInput.name = `items[${rowIndex}][type]`;
        typeInput.value = type;

        // INPUT NOMINAL
        const amountInput = document.createElement('input');

        amountInput.type = 'text';
        amountInput.inputMode = 'numeric';
        amountInput.placeholder = 'Nominal (Rp)';
        amountInput.value = new Intl.NumberFormat('id-ID')
            .format(number(amount));

        amountInput.name = `items[${rowIndex}][amount]`;
        amountInput.className = 'field item-amount';
        amountInput.required = true;

        // TOMBOL HAPUS
        const removeButton = document.createElement('button');

        removeButton.type = 'button';
        removeButton.textContent = 'Hapus';
        removeButton.className =
            'px-4 py-3 rounded-lg bg-rose-900 text-rose-200 text-sm hover:bg-rose-800';

        // FORMAT NOMINAL
        amountInput.addEventListener('input', function () {

            const raw = this.value.replace(/\D/g, '');

            this.value = raw
                ? new Intl.NumberFormat('id-ID').format(Number(raw))
                : '0';

            calculate();
        });

        nameInput.addEventListener('input', calculate);

        // HAPUS BARIS
        removeButton.addEventListener('click', function () {

            row.remove();

            calculate();
        });

        row.append(
            typeInput,
            nameInput,
            amountInput,
            removeButton
        );

        container.appendChild(row);

        rowIndex++;

        calculate();
    }

    // TOTAL SETIAP KATEGORI
    function sumRows(containerId) {

        return [...$(containerId).querySelectorAll('.item-amount')]
            .reduce((total, input) => {
                return total + number(input.value);
            }, 0);
    }

    // PERHITUNGAN GAJI
    function calculate() {

        const weekdayDays = number($('weekday_total_days').value);
        const weekendDays = number($('weekend_total_days').value);

        const weekdayHolidays = number($('weekday_holidays').value);
        const weekendHolidays = number($('weekend_holidays').value);

        const weekdayRate = number($('weekday_rate').value);
        const weekendRate = number($('weekend_rate').value);

        const weekdayPaid = Math.max(
            0,
            weekdayDays - weekdayHolidays
        );

        const weekendPaid = Math.max(
            0,
            weekendDays - weekendHolidays
        );

        const weekdayTotal = weekdayPaid * weekdayRate;
        const weekendTotal = weekendPaid * weekendRate;

        const basic = weekdayTotal + weekendTotal;

        const earnings = sumRows('earningRows');
        const deductions = sumRows('deductionRows');
        const sanctions = sumRows('sanctionRows');

        const gross = basic + earnings;
        const net = gross - deductions - sanctions;
        const advanceAmount = number($('advance_amount').value);
        const remainingSalary = net - advanceAmount;

        // TAMPILAN GAJI POKOK
        $('weekday_paid_days').value = weekdayPaid;
        $('weekend_paid_days').value = weekendPaid;

        $('weekday_total').textContent = rupiah(weekdayTotal);
        $('weekend_total').textContent = rupiah(weekendTotal);

        $('basic_total').textContent = rupiah(basic);

        // TAMPILAN KATEGORI
        $('earningTotal').textContent = rupiah(earnings);
        $('deductionTotal').textContent = rupiah(deductions);
        $('sanctionTotal').textContent = rupiah(sanctions);

        // TAMPILAN RINGKASAN
        $('summaryBasic').textContent = rupiah(basic);
        $('summaryEarning').textContent = rupiah(earnings);
        $('summaryGross').textContent = rupiah(gross);
        $('summaryDeduction').textContent = rupiah(deductions);
        $('summarySanction').textContent = rupiah(sanctions);
        $('summaryNet').textContent = rupiah(net);
        $('summaryAdvance').textContent = rupiah(advanceAmount);
        $('summaryRemaining').textContent = rupiah(remainingSalary);
        $('summaryRemaining').classList.toggle('text-rose-400', remainingSalary < 0);
        $('summaryRemaining').classList.toggle('text-cyan-400', remainingSalary >= 0);
    }

    // MENGHITUNG HARI KALENDER
    async function loadDays() {

        const month = $('period_month').value;
        const year = $('period_year').value;

        if (!month || !year) return;

        try {

            const response = await fetch(
                '{{ route("payrolls.calculate-days") }}',
                {
                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },

                    body: JSON.stringify({
                        period_month: month,
                        period_year: year
                    })
                }
            );

            if (!response.ok) {
                throw new Error('Gagal menghitung jumlah hari.');
            }

            const data = await response.json();

            $('weekday_total_days').value =
                data.weekday_total_days;

            $('weekend_total_days').value =
                data.weekend_total_days;

            calculate();

        } catch (error) {

            alert(error.message);

        }
    }

    // MEMILIH KARYAWAN
    $('employee_id').addEventListener('change', function () {

        const option = this.selectedOptions[0];

        if (!option || !option.value) return;

        $('weekday_rate').value =
            rupiah(number(option.dataset.weekday));

        $('weekend_rate').value =
            rupiah(number(option.dataset.weekend));

        calculate();
    });

    // FORMAT DAN HITUNG GAJI YANG SUDAH DIAMBIL
    $('advance_amount').value = new Intl.NumberFormat('id-ID')
        .format(number($('advance_amount').value));

    $('advance_amount').addEventListener('input', function () {
        const raw = this.value.replace(/\D/g, '');
        this.value = raw
            ? new Intl.NumberFormat('id-ID').format(Number(raw))
            : '0';
        calculate();
    });

    // PERUBAHAN HARI LIBUR
    [
        'weekday_holidays',
        'weekend_holidays'
    ].forEach(id => {

        $(id).addEventListener('input', calculate);

    });

    // PERUBAHAN PERIODE
    [
        'period_month',
        'period_year'
    ].forEach(id => {

        $(id).addEventListener('change', loadDays);

    });

    // TOMBOL TAMBAH
    $('addEarning').addEventListener('click', function () {
        addRow('earning');
    });

    $('addDeduction').addEventListener('click', function () {
        addRow('deduction');
    });

    $('addSanction').addEventListener('click', function () {
        addRow('sanction');
    });

    // FORMAT NOMINAL SEBELUM DIKIRIM
    $('payrollForm').addEventListener('submit', function (event) {

        const month = $('period_month').value;
        const year = $('period_year').value;
        const employee = $('employee_id').value;

        if (!month || !year || !employee) {
            event.preventDefault();
            alert('Lengkapi informasi karyawan dan periode gaji.');
            return;
        }

        $('advance_amount').value = number($('advance_amount').value);

        document.querySelectorAll('.item-amount').forEach(input => {
            input.value = number(input.value);
        });

    });

    // INISIALISASI TARIF SNAPSHOT
    $('weekday_rate').value = rupiah(originalWeekdayRate);
    $('weekend_rate').value = rupiah(originalWeekendRate);

    // Jika karyawan berbeda dari karyawan awal,
    // gunakan tarif karyawan yang sedang dipilih.
    if (number($('employee_id').value) !== originalEmployeeId) {

        const option = $('employee_id').selectedOptions[0];

        if (option && option.value) {
            $('weekday_rate').value =
                rupiah(number(option.dataset.weekday));

            $('weekend_rate').value =
                rupiah(number(option.dataset.weekend));
        }
    }

    // MEMUAT SEMUA ITEM YANG SUDAH ADA
    existingItems.forEach(item => {

        if (
            ['earning', 'deduction', 'sanction'].includes(item.type)
        ) {
            addRow(
                item.type,
                item.name,
                item.amount
            );
        }

    });

    // INISIALISASI PERIODE DAN PERHITUNGAN
    loadDays();

    calculate();

});
</script>

@endsection
