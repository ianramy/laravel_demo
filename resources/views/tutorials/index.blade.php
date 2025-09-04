<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Tutorials</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-900 text-gray-100 font-sans">
    <div class="container mx-auto py-12">
        <h1 class="text-4xl font-bold mb-8 text-center text-indigo-400">All Tutorials</h1>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($tutorials as $tutorial)
                <a href="{{ route('tutorials.show', $tutorial->slug) }}"
                    class="block p-6 bg-gray-800 rounded-lg shadow-lg hover:bg-gray-700 hover:scale-105 transition transform">
                    <h2 class="text-2xl font-semibold text-gray-100">{{ $tutorial->title }}</h2>
                    <p class="mt-2 text-gray-400">{{ $tutorial->description }}</p>
                </a>
            @endforeach
        </div>
    </div>
</body>
</html>
