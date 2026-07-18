<?php

declare(strict_types=1);

use App\Http\Controllers\tenants\TenantRegisterController;
use App\Http\Middleware\TenantCanAccess;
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
	// TenantCanAccess::class,
])->group(function () {
	Route::get('/', [TenantRegisterController::class, 'index'])->name('tenants.home');

	Route::post('/register', [TenantRegisterController::class, 'store'])->name('tenants.register');
});

InitializeTenancyByDomain::$onFail = function ($exception, $request, $next) {
	dd('error domain');
};

InitializeTenancyBySubdomain::$onFail = function ($exception, $request, $next) {
	dd('error subdomain');
};
