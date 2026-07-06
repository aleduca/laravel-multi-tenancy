<?php

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
	$tenant = Tenant::find('empresa2');

	tenancy()->initialize($tenant);

	// dd(tenant()->id);

	// User::withoutTenancy()->get();
	User::all();

	return view('welcome');
});
