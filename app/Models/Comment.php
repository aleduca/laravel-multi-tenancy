<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;
use Stancl\Tenancy\Database\Concerns\BelongsToPrimaryModel;

class Comment extends Model
{
	/** @use HasFactory<\Database\Factories\CommentFactory> */
	use HasFactory,BelongsToPrimaryModel;

	#[Override]
	public function getRelationshipToPrimaryModel(): string
	{
		return 'post';
	}

	public function post():BelongsTo
	{
		return $this->belongsTo(Post::class);
	}

	public function user():BelongsTo
	{
		return $this->belongsTo(User::class);
	}
}
