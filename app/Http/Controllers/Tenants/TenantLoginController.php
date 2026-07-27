<?php

namespace App\Http\Controllers\Tenants;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TenantLoginController extends Controller
{
	public function store(Request $request)
	{
		$data = $request->validate([
			'email' => 'required|email',
			'password' => 'required',
		]);

		if (Auth::attempt($data)) {
			$request->session()->regenerate();

			return redirect(route('tenants.dashboard'));
		}

		return back()->withErrors([
			'email' => 'As credenciais não batem',
		])->withInput();
	}

	public function destroy()
	{
		Auth::logout();

		request()->session()->regenerate();

		return redirect(route('tenants.home'));
	}
}
