<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>{{ $step->title }}</title>
	@vite('resources/css/app.css')
</head>
<body class="bg-gray-900 text-gray-100 font-sans">

	{{-- Back Button --}}
	<a href="{{ route('tutorials.show', $tutorial->slug) }}"
		class="inline-block px-8 py-8 mb-6 text-indigo-400 hover:text-indigo-300 font-semibold transition-colors duration-200">
		&larr; Back to {{ $tutorial->title }}
	</a>

	{{-- Step Title --}}
	<h1 class="text-3xl px-8 lg:text-3xl font-bold text-indigo-400 mb-8 leading-tight lg:px-8">
		{{ $step->title }}
	</h1>

	<div class="block mx-auto px-auto lg:px-12 py-12 max-w-auto">

		{{-- Step Content --}}
		<div class="bg-gray-800 rounded-xl shadow-2xl p-8 lg:p-12 mb-12">
			<div class="prose prose-lg prose-invert max-w-none text-gray-300 space-y-8">
				<p class="text-lg leading-relaxed">{{ $step->content }}</p>

				{{-- Terminal Command with Copy Button --}}
				@if($step->command)
					<div class="not-prose mt-6">
						<div class="bg-gray-900 border border-gray-700 rounded-lg shadow-inner relative group">
							{{-- Terminal Header --}}
							<div class="flex items-center justify-between px-6 py-3 border-b border-gray-700">
								<div class="flex items-center space-x-2">
									<div class="w-3 h-3 rounded-full bg-red-500"></div>
									<div class="w-3 h-3 rounded-full bg-yellow-500"></div>
									<div class="w-3 h-3 rounded-full bg-green-500"></div>
									<span class="ml-3 text-xs text-gray-400">bash</span>
								</div>
								{{-- Copy Button --}}
								<button 
									onclick="copyToClipboard('{{ addslashes($step->command) }}', this)"
									class="copy-btn flex items-center space-x-2 px-3 py-1 text-xs text-gray-400 hover:text-gray-200 bg-gray-800 hover:bg-gray-700 rounded-md border border-gray-600 transition-all duration-200 opacity-0 group-hover:opacity-100">
									<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
										<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
									</svg>
									<span class="copy-text">Copy</span>
								</button>
							</div>
							{{-- Terminal Content --}}
							<div class="p-6 font-mono text-green-400">
								<pre class="overflow-x-auto m-0 text-sm lg:text-base">$ {{ $step->command }}</pre>
							</div>
						</div>
					</div>
				@endif
			</div>
		</div>

		{{-- Navigation --}}
		<div class="flex flex-col sm:flex-row justify-between items-center gap-6 mb-12">
			@if($prev = $tutorial->steps->where('order', '<', $step->order)->sortByDesc('order')->first())
				<a href="{{ route('steps.show', [$tutorial->slug, $prev->slug]) }}"
					class="group flex items-center text-gray-400 hover:text-gray-200 font-semibold transition-colors duration-200 bg-gray-800 px-6 py-3 rounded-lg hover:bg-gray-700">
					<svg class="w-5 h-5 mr-2 transform group-hover:-translate-x-1 transition-transform duration-200" fill="currentColor" viewBox="0 0 20 20">
						<path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"></path>
					</svg>
					{{ $prev->title }}
				</a>
			@else
				<div></div>
			@endif

			@if($next = $tutorial->steps->where('order', '>', $step->order)->sortBy('order')->first())
				<a href="{{ route('steps.show', [$tutorial->slug, $next->slug]) }}"
					class="group flex items-center text-gray-400 hover:text-gray-200 font-semibold transition-colors duration-200 bg-gray-800 px-6 py-3 rounded-lg hover:bg-gray-700">
					{{ $next->title }}
					<svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition-transform duration-200" fill="currentColor" viewBox="0 0 20 20">
						<path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
					</svg>
				</a>
			@endif
		</div>

	</div>

	{{-- Toast Notification --}}
	<div id="toast" class="fixed bottom-6 right-6 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg transform translate-y-20 opacity-0 transition-all duration-300 flex items-center space-x-2">
		<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
			<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
		</svg>
		<span>Command copied to clipboard!</span>
	</div>

	<script>
		function copyToClipboard(text, button) {
			// Use the Clipboard API
			navigator.clipboard.writeText(text).then(function() {
				// Update button state
				const copyText = button.querySelector('.copy-text');
				const originalText = copyText.textContent;
				
				// Change button text temporarily
				copyText.textContent = 'Copied!';
				button.classList.add('text-green-400', 'bg-green-900', 'border-green-600');
				
				// Show toast notification
				showToast();
				
				// Reset button after 2 seconds
				setTimeout(() => {
					copyText.textContent = originalText;
					button.classList.remove('text-green-400', 'bg-green-900', 'border-green-600');
				}, 2000);
				
			}).catch(function(err) {
				// Fallback for older browsers
				fallbackCopy(text, button);
			});
		}

		function fallbackCopy(text, button) {
			const textArea = document.createElement('textarea');
			textArea.value = text;
			textArea.style.position = 'fixed';
			textArea.style.opacity = '0';
			document.body.appendChild(textArea);
			textArea.select();
			
			try {
				document.execCommand('copy');
				showToast();
				
				const copyText = button.querySelector('.copy-text');
				const originalText = copyText.textContent;
				copyText.textContent = 'Copied!';
				button.classList.add('text-green-400', 'bg-green-900', 'border-green-600');
				
				setTimeout(() => {
					copyText.textContent = originalText;
					button.classList.remove('text-green-400', 'bg-green-900', 'border-green-600');
				}, 2000);
				
			} catch (err) {
				console.error('Copy failed:', err);
			}
			
			document.body.removeChild(textArea);
		}

		function showToast() {
			const toast = document.getElementById('toast');
			toast.classList.remove('translate-y-20', 'opacity-0');
			toast.classList.add('translate-y-0', 'opacity-100');
			
			// Hide toast after 3 seconds
			setTimeout(() => {
				toast.classList.remove('translate-y-0', 'opacity-100');
				toast.classList.add('translate-y-20', 'opacity-0');
			}, 0000);
		}
	</script>
</body>
</html>