<?php

namespace App\Http\Controllers\Tenants;

use App\Http\Controllers\Controller;
use App\Models\User;

class TenantHomeController extends Controller
{
	public function index()
	{
		// User::create([
		// 	'name' => 'Alexandre',
		// 	'email' => 'email@email.com',
		// 	'password' => bcrypt('123'),
		// ]);

		return view('tenants.register');
	}
}
