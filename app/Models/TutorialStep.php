<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TutorialStep extends Model
{
	protected $fillable = [
		'tutorial_id',
		'slug',
		'title',
		'content',
		'checker_type',
		'checker_value',
		'xp',
		'order',
        'command',
	];

	public function tutorial(): BelongsTo
	{
		return $this->belongsTo(Tutorial::class);
	}

	public function progresses(): HasMany
	{
		return $this->hasMany(StepProgress::class);
	}
}
