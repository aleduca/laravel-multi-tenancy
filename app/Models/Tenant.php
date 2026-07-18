<?php

namespace App\Models;

use Override;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;
use Stancl\Tenancy\Database\Concerns\HasScopedValidationRules;
use Stancl\Tenancy\Database\Models\Tenant as ModelsTenant;

class Tenant extends ModelsTenant implements TenantWithDatabase
{
	use HasDatabase, HasDomains,HasScopedValidationRules;

	#[Override]
	public static function getCustomColumns(): array
	{
		return [
			'id',
		];
	}
}
