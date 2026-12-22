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
        Schema::create('session_calendar_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutoring_session_id')->constrained('tutoring_sessions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('google_event_id');
            $table->string('meet_link')->nullable();     // stays null while Meet is off
            $table->timestamps();

            $table->unique(['tutoring_session_id', 'user_id']); // one event per person per session
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('session_calendar_events');
    }
};
