<?php

namespace App\Http\Controllers\Tenants;

use App\Http\Controllers\Controller;

class TenantDashboardController extends Controller
{
	public function index()
	{
		return view('tenants.dashboard');
	}
}
