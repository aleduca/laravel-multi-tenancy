<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\Route;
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
	InitializeTenancyBySubdomain::class,
	PreventAccessFromCentralDomains::class,
])->group(function () {
	Route::get('/', function () {
		User::all();

		dd('tenant');

		return view('welcome');
	});
});

InitializeTenancyBySubdomain::$onFail = function ($exception, $request, $next) {
	dd('error');
};
