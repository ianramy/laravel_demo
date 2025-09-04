<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $user->name }}'s Profile</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-900 text-gray-100 font-sans">
    <div class="container mx-auto py-12 max-w-2xl">
        <h1 class="text-4xl font-bold text-indigo-400 mb-4">{{ $user->name }}'s Profile</h1>
        <p class="text-gray-300 mb-6">Total XP: <span class="font-semibold text-indigo-300">{{ $totalXp }}</span></p>

        <h2 class="text-2xl font-semibold mb-4 text-gray-200">Completed Steps</h2>
        <ul class="space-y-2">
            @foreach($user->stepProgresses as $progress)
                <li class="bg-gray-800 p-4 rounded-lg shadow-lg flex justify-between items-center">
                    <span>{{ $progress->step->title }}</span>
                    <span class="text-gray-400">+{{ $progress->xp_awarded }} XP</span>
                </li>
            @endforeach
        </ul>
    </div>
</body>
</html>
