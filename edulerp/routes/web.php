<?php

use Illuminate\Support\Facades\Route;

Route::get('/hello', function() { return 'hi'; });

Route::middleware('guest')->group(function () {
    Route::get('/login', [\App\Http\Controllers\Auth\AuthController::class, 'create'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Auth\AuthController::class, 'store']);
});

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [\App\Http\Controllers\Auth\AuthController::class, 'destroy'])->name('logout');
    
    // Super Admin Routes (Limit to Super Admin Role)
    Route::middleware(['role:super_admin'])->prefix('admin')->group(function () {
        Route::get('/tenants', [\App\Http\Controllers\SuperAdmin\TenantController::class, 'index'])->name('superadmin.tenants.index');
        Route::post('/tenants', [\App\Http\Controllers\SuperAdmin\TenantController::class, 'store'])->name('superadmin.tenants.store');
    });
});

Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->hasRole('super_admin')) {
             return redirect('/admin/tenants');
        }
    }
    return redirect()->route('login');
});
