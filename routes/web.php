<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TypeAttestationController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\LocaleController;

Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::any('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Stocks access for everyone (Admin & Agent)
    Route::get('/stocks', [StockController::class, 'index'])->name('stocks.index');
    Route::post('/stock/sortie', [StockController::class, 'consume'])->name('stocks.consume');

    // Admin only routes
    Route::middleware(['role:Administrateur'])->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('types', TypeAttestationController::class);
        
        Route::get('/stock/create', [StockController::class, 'create'])->name('stocks.create');
        Route::post('/stock/store', [StockController::class, 'store'])->name('stocks.store');
        
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    });
});
