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
        Schema::create('tutoring_matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutoring_request_id')->constrained()->onDelete('cascade');
            $table->foreignId('tutor_id')->constrained('users')->onDelete('cascade');
            $table->enum('matched_by', ['system', 'admin', 'learner']);
            $table->integer('score')->nullable();
            $table->enum('status', ['proposed', 'accepted', 'rejected', 'expired'])->default('proposed');
            $table->timestamps();
            $table->unique(['tutoring_request_id', 'tutor_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tutoring_matches');
    }
};
