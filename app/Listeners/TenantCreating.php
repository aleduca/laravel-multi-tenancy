<?php

namespace App\Listeners;

use Illuminate\Contracts\Events\ShouldBeDiscovered;
use Override;
use Stancl\Tenancy\Events\CreatingTenant;

class TenantCreating implements ShouldBeDiscovered
{
	/**
	 * Create the event listener.
	 */
	public function __construct()
	{
		//
	}

	/**
	 * Handle the event.
	 */
	public function handle(CreatingTenant $event): void
	{
		dd('creating tenant');
	}

	#[Override]
	public static function shouldBeDiscovered(): bool
	{
		return false;
	}
}
