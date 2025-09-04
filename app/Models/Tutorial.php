<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tutorial extends Model
{
	protected $fillable = [
		'slug',
		'title',
		'description',
		'order',
	];

	public function steps(): HasMany
	{
		return $this->hasMany(TutorialStep::class)->orderBy('order');
	}
}
