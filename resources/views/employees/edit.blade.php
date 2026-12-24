
@extends('layouts.app')

@section('title', 'Edit Karyawan - SpotPhoto Payroll')
@section('page-heading', 'Edit Karyawan')

@section('content')

<div class="max-w-4xl mx-auto space-y-6">

    <!-- HEADER -->
    <div>
        <h1 class="text-2xl font-bold text-white">
            Edit Karyawan
        </h1>
        <p class="text-sm text-slate-400 mt-1">
            Perbarui informasi dan tarif gaji karyawan.
        </p>
    </div>

    <!-- FORM -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 md:p-8">

        <form action="{{ route('employees.update', $employee) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-6">

                <!-- KODE KARYAWAN -->
                <div>
                    <label class="block text-sm text-slate-300 mb-2">
                        Kode Karyawan
                    </label>

                    <input type="text"
                           value="{{ $employee->employee_code }}"
                           readonly
                           class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-slate-400 cursor-not-allowed">
                </div>

                <!-- IDENTITAS -->
                <div>
                    <h3 class="text-white font-semibold text-lg mb-4">
                        Informasi Karyawan
                    </h3>

                    <div class="space-y-5">

                        <div>
                            <label class="block text-sm text-slate-300 mb-2">
                                Nama Lengkap
                            </label>

                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $employee->name) }}"
                                   required
                                   class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-blue-500">

                            @error('name')
                                <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label class="block text-sm text-slate-300 mb-2">
                                    Unit Bisnis
                                </label>

                                <select name="business_unit_id"
                                        required
                                        class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-blue-500">

                                    @foreach($businessUnits as $unit)
                                        <option value="{{ $unit->id }}"
                                            @selected(old('business_unit_id', $employee->business_unit_id) == $unit->id)>
                                            {{ $unit->name }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('business_unit_id')
                                    <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm text-slate-300 mb-2">
                                    Jabatan
                                </label>

                                <select name="position_id"
                                        required
                                        class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-blue-500">

                                    @foreach($positions as $position)
                                        <option value="{{ $position->id }}"
                                            @selected(old('position_id', $employee->position_id) == $position->id)>
                                            {{ $position->name }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('position_id')
                                    <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                <div class="border-t border-slate-800"></div>

                <!-- TARIF -->
                <div>
                    <h3 class="text-white font-semibold text-lg mb-2">
                        Tarif Gaji Harian
                    </h3>

                    <p class="text-sm text-slate-400 mb-4">
                        Perubahan tarif berlaku untuk perhitungan payroll berikutnya.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <!-- WEEKDAY -->
                        <div>
                            <label class="block text-sm text-slate-300 mb-2">
                                Tarif Weekday (Senin–Jumat)
                            </label>

                            <div class="flex items-center bg-slate-800 border border-slate-700 rounded-xl overflow-hidden focus-within:border-blue-500">
                                <span class="px-4 text-slate-400">Rp</span>

                                <input
                                    type="text"
                                    name="weekday_rate"
                                    value="{{ number_format((float) old('weekday_rate', $employee->weekday_rate), 0, ',', '.') }}"
                                    inputmode="numeric"
                                    autocomplete="off"
                                    required
                                    class="currency-input w-full bg-transparent border-0 px-2 py-3 text-white focus:ring-0 focus:outline-none">
                            </div>

                            @error('weekday_rate')
                                <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- WEEKEND -->
                        <div>
                            <label class="block text-sm text-slate-300 mb-2">
                                Tarif Weekend (Sabtu–Minggu)
                            </label>

                            <div class="flex items-center bg-slate-800 border border-slate-700 rounded-xl overflow-hidden focus-within:border-blue-500">
                                <span class="px-4 text-slate-400">Rp</span>

                                <input
                                    type="text"
                                    name="weekend_rate"
                                    value="{{ number_format((float) old('weekend_rate', $employee->weekend_rate), 0, ',', '.') }}"
                                    inputmode="numeric"
                                    autocomplete="off"
                                    required
                                    class="currency-input w-full bg-transparent border-0 px-2 py-3 text-white focus:ring-0 focus:outline-none">
                            </div>

                            @error('weekend_rate')
                                <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="border-t border-slate-800"></div>

                <!-- STATUS -->
                <div>
                    <label class="block text-sm text-slate-300 mb-2">
                        Status Karyawan
                    </label>

                    <select name="status"
                            required
                            class="w-full md:w-1/2 bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-blue-500">

                        <option value="active"
                            @selected(old('status', $employee->status) == 'active')>
                            Aktif
                        </option>

                        <option value="inactive"
                            @selected(old('status', $employee->status) == 'inactive')>
                            Nonaktif
                        </option>

                    </select>

                    @error('status')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- ACTION -->
                <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4">

                    <a href="{{ route('employees.index') }}"
                       class="px-5 py-3 rounded-xl border border-slate-700 text-slate-300 text-center hover:bg-slate-800">
                        Batal
                    </a>

                    <button type="submit"
                            class="px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold">
                        Simpan Perubahan
                    </button>

                </div>

            </div>
        </form>

    </div>

</div>

@endsection
