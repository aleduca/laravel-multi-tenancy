<?php

use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// routes/web.php, api.php or any other central route files you have

foreach (config('tenancy.central_domains') as $domain) {
	Route::domain($domain)->group(function () {
		Route::get('/', function () {
			User::all();

			dd('home');

			return view('welcome');
		})->name('home');

		Route::get('/empresa', function () {
			Post::all();

			return view('welcome');
		})->name('home');
	});
}
