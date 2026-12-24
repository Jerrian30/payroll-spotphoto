
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://unpkg.com/lucide@latest"></script>

    <title>@yield('title', 'SpotPhoto Payroll')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-950 text-slate-100 antialiased">

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-slate-900 border-r border-slate-800 text-white flex flex-col shrink-0">

        <div class="px-6 py-7 border-b border-slate-800">
            <h1 class="text-2xl font-bold tracking-wide">
                SPOTPHOTO
            </h1>
            <p class="text-xs text-slate-400 mt-1 tracking-wider">
                PAYROLL MANAGEMENT
            </p>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2">

            <p class="text-xs text-slate-500 uppercase px-3 mb-3 tracking-wider">
                Main Menu
            </p>

            <!-- DASHBOARD -->
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-lg transition
               {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                <span>Dashboard</span>
            </a>

            <!-- DATA KARYAWAN -->
            <a href="{{ route('employees.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-lg transition
               {{ request()->routeIs('employees.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="users" class="w-5 h-5"></i>
                <span>Data Karyawan</span>
            </a>

            <!-- DATA JABATAN -->
            <a href="{{ route('positions.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-lg transition
               {{ request()->routeIs('positions.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="briefcase-business" class="w-5 h-5"></i>
                <span>Data Jabatan</span>
            </a>

            <!-- DATA UNIT BISNIS -->
            <a href="{{ route('business-units.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-lg transition
               {{ request()->routeIs('business-units.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="building-2" class="w-5 h-5"></i>
                <span>Data Unit Bisnis</span>
            </a>

            <p class="text-xs text-slate-500 uppercase px-3 pt-6 mb-3 tracking-wider">
                Payroll
            </p>

            <!-- PENGGAJIAN -->
            <a href="{{ route('payrolls.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-lg transition
               {{ request()->routeIs('payrolls.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="calculator" class="w-5 h-5"></i>
                <span>Penggajian</span>
            </a>

            <!-- PEMBAYARAN GAJI -->
            <div class="flex items-center gap-3 px-3 py-3 rounded-lg text-slate-600 cursor-not-allowed"
                 title="Halaman belum dibuat">
                <i data-lucide="wallet" class="w-5 h-5"></i>
                <span>Pembayaran Gaji</span>
                <span class="ml-auto text-[10px]">Soon</span>
            </div>

            <!-- SLIP GAJI -->
            <a href="{{ route('payrolls.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-lg transition
               {{ request()->routeIs('payrolls.pdf') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="file-text" class="w-5 h-5"></i>
                <span>Slip Gaji</span>
            </a>

            <p class="text-xs text-slate-500 uppercase px-3 pt-6 mb-3 tracking-wider">
                Performance
            </p>

            <!-- EMPLOYEE OF THE MONTH -->
            <a href="{{ route('eom.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-lg transition
               {{ request()->routeIs('eom.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="trophy" class="w-5 h-5"></i>
                <span>Employee of The Month</span>
            </a>

            <!-- LAPORAN -->
            <div class="flex items-center gap-3 px-3 py-3 rounded-lg text-slate-600 cursor-not-allowed"
                 title="Halaman belum dibuat">
                <i data-lucide="chart-no-axes-combined" class="w-5 h-5"></i>
                <span>Laporan</span>
                <span class="ml-auto text-[10px]">Soon</span>
            </div>

        </nav>

        <div class="p-5 border-t border-slate-800 text-xs text-slate-500">
            SpotPhoto Payroll System
            <br>
            Version 1.0
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 min-w-0 bg-slate-950">

        <header class="bg-slate-900 border-b border-slate-800 px-8 py-5 flex justify-between items-center">

            <div>
                <h2 class="font-semibold text-lg text-white">
                    @yield('page-heading', 'Dashboard')
                </h2>

                <p class="text-sm text-slate-400">
                    Payroll Management System
                </p>
            </div>

            <div class="text-sm font-medium text-slate-300">
                Administrator
            </div>

        </header>

        <div class="p-8">
            @yield('content')
        </div>

    </main>

</div>

@stack('scripts')

<script>
    lucide.createIcons();
</script>

</body>
</html>
