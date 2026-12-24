
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\BusinessUnitController;
use App\Http\Controllers\PayrollController;

Route::get('/', function () {
    return view('dashboard.index');
})->name('dashboard');

// Data karyawan
Route::resource('employees', EmployeeController::class);

// Data jabatan
Route::resource('positions', PositionController::class);

// Data unit bisnis
Route::resource('business-units', BusinessUnitController::class);

Route::patch(
    '/business-units/{businessUnit}/toggle-status',
    [BusinessUnitController::class, 'toggleStatus']
)->name('business-units.toggle-status');

// Payroll
Route::post(
    '/payrolls/calculate-days',
    [PayrollController::class, 'calculateDays']
)->name('payrolls.calculate-days');

Route::resource('payrolls', PayrollController::class);

Route::get(
    '/payrolls/{payroll}/pdf',
    [PayrollController::class, 'pdf']
)->name('payrolls.pdf');
