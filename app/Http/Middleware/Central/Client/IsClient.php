<?php

namespace App\Http\Middleware\Central\Client;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsClient
{
	/**
	 * Handle an incoming request.
	 *
	 * @param  Closure(Request): (Response)  $next
	 */
	public function handle(Request $request, Closure $next): Response
	{
		if (!Auth::check() || Auth::user()->is_admin) {
			abort(403);
		}

		return $next($request);
	}
}
