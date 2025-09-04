<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
	public function show()
	{
		$user = Auth::user()->load('stepProgresses.step.tutorial');
		$totalXp = $user->stepProgresses->sum('xp_awarded');

		return view('profile', compact('user', 'totalXp'));
	}
}
