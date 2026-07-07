<?php

use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
	User::all();

	return view('welcome');
})->name('home');

Route::get('/empresa', function () {
	Post::all();

	return view('welcome');
})->name('home');
