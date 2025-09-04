<?php

namespace App\Http\Controllers;

use App\Models\Quest;
use Illuminate\Http\Request;

class QuestController extends Controller
{
	public function index()
	{
		$quests = Quest::all();
		return view('quests.index', compact('quests'));
	}

	public function store(Request $request)
	{
		Quest::create($request->only('title', 'description'));
		return redirect()->route('quests.index');
	}

	public function update(Request $request, Quest $quest)
	{
		$quest->update([
			'completed' => !$quest->completed
		]);
		return redirect()->route('quests.index');
	}

	public function destroy(Quest $quest)
	{
		$quest->delete();
		return redirect()->route('quests.index');
	}
}
