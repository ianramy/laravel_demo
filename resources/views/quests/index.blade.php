<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Quest Log</title>
	@vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-900 via-purple-800 to-pink-700 text-gray-100 p-8">

	<div class="max-w-2xl mx-auto">
		<h1 class="text-4xl font-bold mb-6 text-center drop-shadow-md">📜 Quest Log</h1>

		{{-- Progress Bar --}}
		@php
			$total = $quests->count();
			$completed = $quests->where('completed', true)->count();
			$progress = $total > 0 ? round(($completed / $total) * 100) : 0;
		@endphp

		<div class="mb-8">
			<div class="flex justify-between text-sm mb-1">
				<span>XP Progress</span>
				<span>{{ $progress }}%</span>
			</div>
			<div class="w-full bg-gray-800 rounded-full h-4 overflow-hidden shadow-inner">
				<div 
					class="h-4 bg-gradient-to-r from-green-400 via-yellow-400 to-pink-500 transition-all duration-500"
					style="width: {{ $progress }}%"
				></div>
			</div>
			<p class="text-center text-sm mt-2 italic">
				{{ $completed }} / {{ $total }} quests completed
			</p>
		</div>

		{{-- New Quest Form --}}
		<div class="bg-white/10 rounded-lg p-6 shadow-lg mb-8">
			<form action="{{ route('quests.store') }}" method="POST" class="space-y-4">
				@csrf
				<input 
					type="text" 
					name="title" 
					placeholder="Quest Title" 
					required
					class="w-full px-4 py-2 rounded bg-gray-800 text-gray-100 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-pink-500"
				>
				<textarea 
					name="description" 
					placeholder="Quest details..." 
					class="w-full px-4 py-2 rounded bg-gray-800 text-gray-100 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-pink-500"
				></textarea>
				<button 
					type="submit"
					class="w-full py-2 rounded bg-pink-600 hover:bg-pink-700 font-semibold shadow-md"
				>
					➕ Add Quest
				</button>
			</form>
		</div>

		{{-- Quest List --}}
		<ul class="space-y-4">
			@forelse ($quests as $quest)
				<li class="bg-white/10 rounded-lg p-4 flex items-center justify-between shadow-md">
					<div class="flex items-center gap-3">
						<form action="{{ route('quests.update', $quest) }}" method="POST">
							@csrf
							@method('PUT')
							<button 
								type="submit"
								class="text-2xl"
							>
								{{ $quest->completed ? '✅' : '⬜' }}
							</button>
						</form>
						<div>
							<p class="font-bold {{ $quest->completed ? 'line-through text-gray-400' : '' }}">
								{{ $quest->title }}
							</p>
							<p class="text-sm text-gray-300">
								{{ $quest->description }}
							</p>
						</div>
					</div>
					<form action="{{ route('quests.destroy', $quest) }}" method="POST">
						@csrf
						@method('DELETE')
						<button 
							type="submit"
							class="text-red-400 hover:text-red-600 text-lg"
						>
							🗑️
						</button>
					</form>
				</li>
			@empty
				<li class="text-center text-gray-300 italic">No quests yet… Add your first one!</li>
			@endforelse
		</ul>
	</div>

</body>
</html>
