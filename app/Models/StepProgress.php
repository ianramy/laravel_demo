<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StepProgress extends Model
{
	protected $fillable = [
		'tutorial_step_id',
		'user_id',
		'session_id',
		'xp_awarded',
		'meta',
		'completed_at',
	];

	protected $casts = [
		'meta' => 'array',
		'completed_at' => 'datetime',
	];

	public function step(): BelongsTo
	{
		return $this->belongsTo(TutorialStep::class, 'tutorial_step_id');
	}

	public function user(): BelongsTo
	{
		return $this->belongsTo(User::class);
	}
}
