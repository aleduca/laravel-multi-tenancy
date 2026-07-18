<?php

namespace App\Http\Controllers\tenants;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
			'email' => Rule::unique('users')->where('tenant_id', tenant('id')),
			// 'email' => tenant()->unique('users'),
			'password' => 'required',
		]);

		User::create($data);

		return back();
	}
}
