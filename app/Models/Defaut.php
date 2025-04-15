<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Defaut extends Model
{
	protected $guarded = ['id'];

	public function questions(): BelongsTo
	{
		return $this->belongsTo(Question::class);
	}
}
