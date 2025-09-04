<?php

namespace App\Http\Controllers;

use App\Models\TutorialStep;
use App\Models\StepProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StepProgressController extends Controller
{
	// POST /steps/{step}/complete
	public function complete(TutorialStep $step)
	{
		$user = Auth::user();

		StepProgress::updateOrCreate(
			[
				'user_id' => $user->id,
				'tutorial_step_id' => $step->id,
			],
			[
				'completed_at' => now(),
				'xp_awarded' => $step->xp,
			]
		);

		return back()->with('success', 'Step completed!');
	}

	// DELETE /steps/{step}/progress
	public function reset(TutorialStep $step)
	{
		$user = Auth::user();

		StepProgress::where('user_id', $user->id)
			->where('tutorial_step_id', $step->id)
			->delete();

		return back()->with('success', 'Progress reset.');
	}
}
