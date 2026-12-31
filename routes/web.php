
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\BusinessUnitController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\EomController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\InventoryCategoryController;
use App\Http\Controllers\InventoryItemController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\InventoryPurchaseController;

Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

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

// Employee of the Month
Route::get('/eom', [EomController::class, 'index'])
    ->name('eom.index');

Route::post('/eom/scores', [EomController::class, 'store'])
    ->name('eom.scores.store');

    // Laporan Payroll
Route::get('/reports', [ReportController::class, 'index'])
    ->name('reports.index');

Route::get('/reports/unit-pdf', [ReportController::class, 'unitPdf'])
    ->name('reports.unit-pdf');

Route::get('/reports/slips-pdf', [ReportController::class, 'slipsPdf'])
    ->name('reports.slips-pdf');

Route::get('/reports/overall-pdf', [ReportController::class, 'overallPdf'])
    ->name('reports.overall-pdf');

    Route::prefix('inventory')->name('inventory.')->group(function () {

    Route::resource('categories', InventoryCategoryController::class);

    Route::resource('items', InventoryItemController::class);

});

Route::prefix('inventory')->name('inventory.')->group(function () {

    Route::resource('categories', InventoryCategoryController::class);

    Route::resource('items', InventoryItemController::class);

});
Route::prefix('inventory')->name('inventory.')->group(function () {
    Route::resource('categories', InventoryCategoryController::class);
    Route::resource('items', InventoryItemController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('purchases', InventoryPurchaseController::class)
    ->only(['index', 'create', 'store', 'show', 'destroy']);
});

