<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

foreach (config('tenancy.central_domains') as $domain) {
	Route::domain($domain)->group(function () {
		Route::get('/', [LoginController::class, 'index'])->name('central.home');

		Route::post('/', [LoginController::class, 'store'])->name('central.login');
	});
}
