<?php

namespace App\Http\Controllers;

use App\Models\Tutorial;
use App\Models\TutorialStep;

class TutorialStepController extends Controller
{
	// GET /tutorials/{tutorial:slug}/steps/{step:slug}
	public function show(Tutorial $tutorial, TutorialStep $step)
	{
		if ($step->tutorial_id !== $tutorial->id) {
			abort(404, 'Step not part of this tutorial.');
		}

		return view('tutorials.step', compact('tutorial', 'step'));
	}
}
