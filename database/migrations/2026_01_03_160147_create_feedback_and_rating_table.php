<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('feedback_and_ratings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('session_id')
                ->constrained('tutoring_sessions')
                ->cascadeOnDelete();

            $table->foreignId('from_user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('to_user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->enum('from_role', ['learner', 'tutor']);
            $table->tinyInteger('rating'); // 1–5
            $table->text('comment');
            $table->timestamps();

            $table->unique(['session_id', 'from_user_id']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feedback_and_rating');
    }
};
