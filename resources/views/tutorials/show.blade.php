<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $tutorial->title }}</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-900 text-gray-100 font-sans">
        {{-- Back to Home --}}
        <a href="{{ route('tutorials.index') }}"
            class="inline-block px-8 py-8 mb-6 text-indigo-400 hover:text-indigo-300 font-semibold">
            &larr; Back to All Tutorials
        </a>

    <div class="container mx-auto py-12">

        <h1 class="text-4xl font-bold text-indigo-400 mb-4">{{ $tutorial->title }}</h1>
        <p class="text-gray-300 mb-8">{{ $tutorial->description }}</p>

        <h2 class="text-2xl font-semibold mb-4 text-gray-200">Steps</h2>
        <ul class="space-y-4">
            @foreach($tutorial->steps as $step)
                <li>
                    <a href="{{ route('steps.show', [$tutorial->slug, $step->slug]) }}"
                        class="block p-4 bg-gray-800 rounded-lg shadow-lg hover:bg-gray-700 hover:scale-105 transition transform">
                        {{ $step->title }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</body>
</html>
