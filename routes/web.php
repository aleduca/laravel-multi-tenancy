<?php

use App\Http\Controllers\Central\Admin\DashboardAdminHomeController;
use App\Http\Controllers\LoginController;
use App\Http\Middleware\Central\Admin\IsAdmin;
use Illuminate\Support\Facades\Route;

foreach (config('tenancy.central_domains') as $domain) {
	Route::domain($domain)->group(function () {
		Route::get('/', [LoginController::class, 'index'])->name('central.home');

		Route::post('/', [LoginController::class, 'store'])->name('central.login');

		Route::delete('/logout', [LoginController::class, 'destroy'])->name('central.logout');

		// dashboard admin
		Route::middleware(IsAdmin::class, 'verified')
		->prefix('admin/dashboard')
		->name('central.admin.')
		->group(function () {
			Route::get('/', [DashboardAdminHomeController::class, 'index'])->name('dashboard');
		});

		// dashboard client
		Route::middleware('auth', 'verified')
		->prefix('client/dashboard')
		->name('central.client.')
		->group(function () {
			//
		});
	});
}
