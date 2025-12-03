<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ShortUrlController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function () {





    Route::get('login', [AuthController::class, 'showLoginForm'])->name('admin.login.show');
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');




    Route::post('login', [AuthController::class, 'login'])->name('admin.login');
    Route::post('logout', [AuthController::class, 'logout'])->name('admin.logout');


    Route::middleware(['auth'])->group(function () {

        Route::get('dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

        Route::get('shorturl/index', [ShortUrlController::class, 'index'])->name('shorturl.index');
        Route::get('shorturl/form', [ShortUrlController::class, 'form'])->name('shorturl.form');
        Route::post('shorturl/store', [ShortUrlController::class, 'store'])->name('shorturl.store');

        Route::get('company/index', [CompanyController::class, 'index'])->name('company.index');
        Route::get('company/form', [CompanyController::class, 'form'])->name('company.form');
        Route::post('inviteUser', [CompanyController::class, 'inviteUser'])->name('company.invite.store');
    });


    Route::get('invite/accept/{token}', [CompanyController::class, 'inviteUseraccept'])->name('invite.accept');
    Route::get('invite/reject/{token}', [CompanyController::class, 'inviteUserReject'])->name('invite.reject');
});

Route::get('/s/{code}', [CompanyController::class, 'visit'])
    ->name('short.visit')
    ->middleware('auth');
