<?php

namespace App\Http\Controllers\Tenants;

use App\Http\Controllers\Controller;

class TenantHomeController extends Controller
{
	public function index()
	{
		return view('tenants.home');
	}
}
