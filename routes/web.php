<?php

use App\Http\Controllers\Central\Admin\DashboardAdminHomeController;
use App\Http\Controllers\Central\Client\DashboardClientHomeController;
use App\Http\Controllers\Central\LoginController;
use App\Http\Controllers\Central\UserController;
use App\Http\Middleware\Central\Admin\IsAdmin;
use App\Http\Middleware\Central\Client\IsClient;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Route;

foreach (config('tenancy.central_domains') as $domain) {
	Route::domain($domain)->group(function () {
		Route::get('/', [LoginController::class, 'index'])->name('central.home');

		Route::post('/', [LoginController::class, 'store'])->name('central.login');

		Route::delete('/logout', [LoginController::class, 'destroy'])->name('central.logout');

		Route::get('/user/create', [UserController::class, 'create'])->name('central.user.create');

		Route::post('/user', [UserController::class, 'store'])->name('central.user.store');

		Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
			$request->fulfill();

			// Redireciona após ativar a conta
			return redirect(route('central.client.dashboard'));
		})->middleware(['auth', 'signed'])->name('verification.verify');

		// dashboard admin
		Route::middleware(IsAdmin::class, 'verified')
		->prefix('admin/dashboard')
		->name('central.admin.')
		->group(function () {
			Route::get('/', [DashboardAdminHomeController::class, 'index'])->name('dashboard');
		});

		// dashboard client
		Route::middleware(IsClient::class, 'verified')
		->prefix('client/dashboard')
		->name('central.client.')
		->group(function () {
			Route::get('/', [DashboardClientHomeController::class, 'index'])->name('dashboard');
		});
	});
}
