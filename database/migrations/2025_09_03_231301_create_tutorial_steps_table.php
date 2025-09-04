<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	public function up(): void
	{
		Schema::create('tutorial_steps', function (Blueprint $table) {
			$table->id();
			$table->foreignId('tutorial_id')->constrained()->cascadeOnDelete();
			$table->string('slug')->nullable();
			$table->string('title');
			$table->text('content')->nullable();
			$table->string('checker_type')->nullable();   // e.g. "route_uri_exists"
			$table->text('checker_value')->nullable();    // e.g. "/hello"
			$table->integer('xp')->default(50);
			$table->integer('order')->default(0);
            $table->text('command')->nullable();
			$table->timestamps();
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('tutorial_steps');
	}
};
