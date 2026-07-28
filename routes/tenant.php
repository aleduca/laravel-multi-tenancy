<?php

declare(strict_types=1);

use App\Http\Controllers\Tenants\TenantDashboardController;
use App\Http\Controllers\Tenants\TenantHomeController;
use App\Http\Controllers\Tenants\TenantLoginController;
use App\Http\Controllers\tenants\TenantRegisterController;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomainOrSubdomain;
use Stancl\Tenancy\Middleware\InitializeTenancyBySubdomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here you can register the tenant routes for your application.
| These routes are loaded by the TenantRouteServiceProvider.
|
| Feel free to customize them however you want. Good luck!
|
*/

Route::middleware([
	'web',
	InitializeTenancyByDomainOrSubdomain::class,
	PreventAccessFromCentralDomains::class,
	'auth',
])->group(function () {
	Route::get('/', [TenantHomeController::class, 'index'])->name('tenants.home')->withoutMiddleware('auth');

	Route::get('/dashboard', [TenantDashboardController::class, 'index'])->name('tenants.dashboard');

	Route::post('/login', [TenantLoginController::class, 'store'])->name('tenants.login')->withoutMiddleware('auth');

	Route::delete('/logout', [TenantLoginController::class, 'destroy'])->name('tenants.logout');

	Route::post('/register', [TenantRegisterController::class, 'store'])->name('tenants.register');
});

InitializeTenancyByDomain::$onFail = function ($exception, $request, $next) {
	dd('error domain');
};

InitializeTenancyBySubdomain::$onFail = function ($exception, $request, $next) {
	dd('error subdomain');
};
