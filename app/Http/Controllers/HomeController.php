<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
	public function index()
	{
		// $tenants = Tenant::all();
		// 		$tenants->each(function ($tenant) {
		// 			$tenant->run(function () {
		// 				User::create([
		// 					'name' => 'Joao',
		// 					'email' => 'email3@email.com',
		// 					'password' => bcrypt('123'),
		// 				]);
		// 			});
		// 		});
		// $tenant = Tenant::find('empresa1');
		// $tenant->run(function () {
		// 	User::create([
		// 		'name' => 'Joao',
		// 		'email' => 'email3@email.com',
		// 		'password' => bcrypt('123'),
		// 	]);
		// });

		return view('welcome');
	}
}
