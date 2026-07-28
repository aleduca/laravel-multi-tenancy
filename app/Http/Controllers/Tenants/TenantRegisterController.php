<?php

namespace App\Http\Controllers\tenants;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class TenantRegisterController extends Controller
{
	public function index()
	{
		return view('tenants.register');
	}

	public function store(Request $request)
	{
		$data = $request->validate([
			'name' => 'required',
			'email' => 'unique:users',
			// 'email' => tenant()->unique('users'),
			'password' => 'required',
		]);

		User::create($data);

		return back();
	}
}
