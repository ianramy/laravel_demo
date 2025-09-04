<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	public function up(): void
	{
		Schema::create('step_progresses', function (Blueprint $table) {
			$table->id();
			$table->foreignId('tutorial_step_id')->constrained('tutorial_steps')->cascadeOnDelete();
			$table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
			$table->string('session_id', 128)->nullable(); // fallback for guests
			$table->integer('xp_awarded')->default(0);
			$table->json('meta')->nullable();
			$table->timestamp('completed_at')->useCurrent();
			$table->timestamps();

			$table->unique(['tutorial_step_id', 'user_id', 'session_id'], 'unique_step_user_session');
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('step_progresses');
	}
};
