<?php
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\OutletController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Admin\ActivityLogController; // <-- TAMBAHKAN INI

use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
});

Route::post('logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/packages/search', [PackageController::class, 'search'])->name('packages.search');
        Route::get('/users/search', [UserController::class, 'search'])->name('users.search');
        Route::get('/outlets/search', [OutletController::class, 'search'])->name('outlets.search');
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('outlets', OutletController::class);
        Route::resource('users', UserController::class);
        Route::resource('packages', PackageController::class);

        // --- ROUTE BARU UNTUK ACTIVITY LOGS ---
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
        // ------------------------------------
});

// Kasir
Route::middleware(['auth', 'role:kasir'])
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function() {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Owner
Route::middleware(['auth', 'role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Kombinasi (Admin + Kasir)
Route::middleware(['auth', 'role:admin,kasir'])->group(function () {
    Route::get('customers/search', [CustomerController::class, 'search'])->name('customers.search');
    Route::get('transactions/{transaction}/print', [TransactionController::class, 'printInvoice'])->name('transactions.print');
    Route::resource('customers', CustomerController::class);
    Route::resource('transactions', TransactionController::class);
    Route::post('/transactions/{transaction}/pay', [TransactionController::class, 'pay'])->name('transactions.pay');
    Route::patch('/transactions/{transaction}/status', [TransactionController::class, 'updateStatus'])->name('transactions.updateStatus');
});

// Laporan
Route::middleware('auth')->prefix('laporan')->name('laporan.')->group(function () {
    Route::get('/', [DashboardController::class, 'showReportPage'])->name('index');
    Route::get('/generate', [DashboardController::class, 'generateReport'])->name('generate');
    Route::get('/export', [DashboardController::class, 'exportReport'])->name('export');
});
