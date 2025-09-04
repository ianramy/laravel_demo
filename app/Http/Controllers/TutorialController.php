<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Tutorial;
use Illuminate\Http\Request;

class TutorialController extends Controller
{
	// GET /api/tutorials
	public function index()
	{
		// Return all tutorials (maybe paginated later)
		$tutorials = Tutorial::orderBy('order')->get();
        return view('tutorials.index', compact('tutorials'));
	}

	// GET /api/tutorials/{tutorial:slug}
	public function show(Tutorial $tutorial)
	{
		// Include steps if you want
		$tutorial->load('steps');
        return view('tutorials.show', compact('tutorial'));
	}
}
