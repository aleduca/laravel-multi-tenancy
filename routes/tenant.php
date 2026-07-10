<?php

declare(strict_types=1);

use App\Models\User;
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
])->group(function () {
	Route::get('/dashboard', function () {
		User::all();

		return view('welcome');
	});
});

InitializeTenancyByDomain::$onFail = function ($exception, $request, $next) {
	dd('error domain');
};

InitializeTenancyBySubdomain::$onFail = function ($exception, $request, $next) {
	dd('error subdomain');
};
