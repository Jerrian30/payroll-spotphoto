
@extends('layouts.app')

@section('title', 'Dashboard - SpotPhoto Payroll')
@section('page-heading', 'Dashboard Overview')

@section('content')

<div class="space-y-7">

    <!-- PAGE TITLE -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">
                Dashboard Payroll
            </h1>
            <p class="text-sm text-slate-400 mt-1">
                Monitoring penggajian karyawan SpotPhoto.
            </p>
        </div>

        <!-- FILTER INSTANSI -->
        <div>
            <select id="filterInstansi"
                class="bg-slate-800 text-white border border-slate-700 rounded-lg px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-blue-500">

                <option value="all">Semua Instansi</option>
                <option value="spot1">SpotPhoto 1</option>
                <option value="spot2">SpotPhoto 2</option>

            </select>
        </div>
    </div>

    <!-- STATISTICS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        <!-- TOTAL GAJI -->
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm">
            <div class="flex justify-between items-center">
                <span class="text-sm text-slate-500">Total Gaji Keseluruhan</span>

                <div class="bg-blue-50 text-blue-600 p-2 rounded-lg">
                    <i data-lucide="wallet"></i>
                </div>
            </div>

            <h2 id="totalGaji"
                class="text-2xl font-bold mt-4 text-slate-900">
                Rp 0
            </h2>

            <p class="text-xs text-slate-400 mt-2">
                Total gaji bersih
            </p>
        </div>

        <!-- BELUM DIBAYAR -->
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm">
            <div class="flex justify-between items-center">
                <span class="text-sm text-slate-500">Belum Dibayarkan</span>

                <div class="bg-orange-50 text-orange-600 p-2 rounded-lg">
                    <i data-lucide="clock"></i>
                </div>
            </div>

            <h2 id="belumDibayar"
                class="text-2xl font-bold mt-4 text-slate-900">
                Rp 0
            </h2>

            <p class="text-xs text-slate-400 mt-2">
                Sisa kewajiban pembayaran
            </p>
        </div>

        <!-- TOTAL POTONGAN -->
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm">
            <div class="flex justify-between items-center">
                <span class="text-sm text-slate-500">Total Potongan</span>

                <div class="bg-red-50 text-red-600 p-2 rounded-lg">
                    <i data-lucide="trending-down"></i>
                </div>
            </div>

            <h2 id="totalPotongan"
                class="text-2xl font-bold mt-4 text-slate-900">
                Rp 0
            </h2>

            <p class="text-xs text-slate-400 mt-2">
                Sanksi dan potongan karyawan
            </p>
        </div>

        <!-- JUMLAH KARYAWAN -->
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm">
            <div class="flex justify-between items-center">
                <span class="text-sm text-slate-500">Jumlah Karyawan</span>

                <div class="bg-green-50 text-green-600 p-2 rounded-lg">
                    <i data-lucide="users"></i>
                </div>
            </div>

            <h2 id="jumlahKaryawan"
                class="text-2xl font-bold mt-4 text-slate-900">
                0
            </h2>

            <p class="text-xs text-slate-400 mt-2">
                Karyawan aktif
            </p>
        </div>

    </div>

    <!-- CHART -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">

        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-6">

            <div>
                <h3 class="font-bold text-lg text-slate-900">
                    Grafik Pembayaran Gaji
                </h3>

                <p class="text-sm text-slate-500">
                    Total gaji yang benar-benar dibayarkan setiap bulan.
                </p>
            </div>

            <select id="filterTahun"
                class="bg-white text-slate-800 border border-slate-200 rounded-lg px-3 py-2 text-sm">

                <option value="2026">2026</option>
                <option value="2027">2027</option>

            </select>
        </div>

        <div class="h-80">
            <canvas id="payrollChart"></canvas>
        </div>

    </div>

    <!-- PAYMENT SUMMARY -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-6 border-b border-slate-100">
            <h3 class="font-bold text-lg text-slate-900">
                Ringkasan Pembayaran
            </h3>

            <p class="text-sm text-slate-500 mt-1">
                Contoh data pembayaran karyawan.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Karyawan</th>
                        <th class="px-6 py-4">Instansi</th>
                        <th class="px-6 py-4">Gaji Bersih</th>
                        <th class="px-6 py-4">Sudah Dibayar</th>
                        <th class="px-6 py-4">Sisa</th>
                    </tr>
                </thead>

                <tbody id="paymentTable"
                    class="divide-y divide-slate-100 text-slate-700">
                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script type="module">

// ========================================
// DATA CONTOH
// ========================================

const payrollData = [
    {
        name: 'Rafly',
        unit: 'spot1',
        salary: 2560000,
        paid: 960000,
        deduction: 80000,
        employees: 1,
        monthly: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 960000, 0]
    },
    {
        name: 'Karyawan B',
        unit: 'spot2',
        salary: 2500000,
        paid: 2000000,
        deduction: 100000,
        employees: 1,
        monthly: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 2000000, 0]
    }
];

// ========================================
// FORMAT RUPIAH
// ========================================

const rupiah = value =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    }).format(value);

// ========================================
// CHART
// ========================================

const ctx = document.getElementById('payrollChart');

const chart = new window.Chart(ctx, {

    type: 'bar',

    data: {
        labels: [
            'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
        ],

        datasets: [{
            label: 'Pembayaran Gaji',
            data: Array(12).fill(0),
            backgroundColor: '#315B91',
            borderRadius: 6,
            maxBarThickness: 38
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: {
                display: false
            },

            tooltip: {
                callbacks: {
                    label: context => rupiah(context.raw)
                }
            }
        },

        scales: {

            y: {
                beginAtZero: true,

                ticks: {
                    color: '#64748B',
                    callback: value =>
                        'Rp ' + value.toLocaleString('id-ID')
                },

                grid: {
                    color: '#F1F5F9'
                }
            },

            x: {
                ticks: {
                    color: '#64748B'
                },

                grid: {
                    display: false
                }
            }
        }
    }
});

// ========================================
// UPDATE DASHBOARD
// ========================================

function updateDashboard() {

    const unit = document.getElementById('filterInstansi').value;
    const year = document.getElementById('filterTahun').value;

    const filtered = payrollData.filter(item =>
        unit === 'all' || item.unit === unit
    );

    // PERHITUNGAN STATISTIK

    const totalSalary = filtered.reduce(
        (sum, item) => sum + item.salary, 0
    );

    const totalPaid = filtered.reduce(
        (sum, item) => sum + item.paid, 0
    );

    const totalDeduction = filtered.reduce(
        (sum, item) => sum + item.deduction, 0
    );

    const totalEmployees = filtered.length;

    // TAMPILKAN STATISTIK

    document.getElementById('totalGaji').textContent =
        rupiah(totalSalary);

    document.getElementById('belumDibayar').textContent =
        rupiah(totalSalary - totalPaid);

    document.getElementById('totalPotongan').textContent =
        rupiah(totalDeduction);

    document.getElementById('jumlahKaryawan').textContent =
        totalEmployees;

    // PERHITUNGAN GRAFIK

    const monthly = Array(12).fill(0);

    filtered.forEach(item => {

        item.monthly.forEach((amount, index) => {

            monthly[index] += amount;

        });

    });

    chart.data.datasets[0].data = monthly;

    chart.update();

    // TABEL PEMBAYARAN

    document.getElementById('paymentTable').innerHTML =

        filtered.map(item => `

            <tr class="hover:bg-slate-50 transition">

                <td class="px-6 py-4 font-medium text-slate-900">
                    ${item.name}
                </td>

                <td class="px-6 py-4">
                    ${item.unit === 'spot1' ? 'SpotPhoto 1' : 'SpotPhoto 2'}
                </td>

                <td class="px-6 py-4">
                    ${rupiah(item.salary)}
                </td>

                <td class="px-6 py-4 text-green-600 font-medium">
                    ${rupiah(item.paid)}
                </td>

                <td class="px-6 py-4 text-orange-600 font-medium">
                    ${rupiah(item.salary - item.paid)}
                </td>

            </tr>

        `).join('');

}

// ========================================
// EVENT FILTER
// ========================================

document.getElementById('filterInstansi')
    .addEventListener('change', updateDashboard);

document.getElementById('filterTahun')
    .addEventListener('change', updateDashboard);

// ========================================
// INITIAL LOAD
// ========================================

updateDashboard();

</script>
@endpush
