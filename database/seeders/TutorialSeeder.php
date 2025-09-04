<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tutorial;
use App\Models\TutorialStep;

class TutorialSeeder extends Seeder
{
	public function run(): void
	{
		// Create the main tutorial (questline)
		$tutorial = Tutorial::create([
			'slug' => 'laravel-basics',
			'title' => 'Laravel Basics',
			'description' => 'Learn how to install, configure, and run your first Laravel app!',
			'order' => 1,
		]);

		// Create steps (quests) with concise, precise content
		$tutorial->steps()->createMany([
			[
                'slug' => 'install-php-composer',
                'title' => 'Install PHP & Composer',
                'content' => "Laravel requires PHP 8+ and Composer. Check your PHP version with `php -v` - you need version 8.0 or higher. Verify Composer installation with `composer -V`. If either is missing, install from their official websites. Both tools are essential for Laravel development.",
                'command' => 'php -v && composer -V',
                'checker_type' => 'command_check',
                'checker_value' => 'php -v',
                'xp' => 100,
                'order' => 1,
            ],
            [
                'slug' => 'create-laravel-project',
                'title' => 'Create a Laravel Project',
                'content' => "Use Composer to create a new Laravel project. Run the command below to generate a project called `laravel_demo`. This downloads Laravel and sets up the complete folder structure. Navigate to the project folder with `cd laravel_demo` when finished.",
                'command' => 'composer create-project laravel/laravel laravel_demo && cd laravel_demo',
                'checker_type' => 'file_exists',
                'checker_value' => 'laravel_demo/artisan',
                'xp' => 150,
                'order' => 2,
            ],
            [
                'slug' => 'run-dev-server',
                'title' => 'Run the Dev Server',
                'content' => "Start Laravel's built-in development server to view your application. Run the command inside your project folder, then open `http://127.0.0.1:8000` in your browser. You should see the Laravel welcome page confirming everything works correctly.",
                'command' => 'php artisan serve',
                'checker_type' => 'url_check',
                'checker_value' => 'http://127.0.0.1:8000',
                'xp' => 200,
                'order' => 3,
            ],
            [
                'slug' => 'create-first-route',
                'title' => 'Create Your First Route',
                'content' => "Routes tell Laravel how to respond to URLs. Open `routes/web.php` and add the route shown below. This creates a `/hello` endpoint that returns a greeting. Visit `http://127.0.0.1:8000/hello` to test your first custom route.",
                'command' => 'Route::get("/hello", fn() => "Hello, adventurer!");',
                'checker_type' => 'route_uri_exists',
                'checker_value' => '/hello',
                'xp' => 250,
                'order' => 4,
            ],
		]);
	}
}
