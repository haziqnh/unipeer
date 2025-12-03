<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('tutor_applications', function (Blueprint $table) {
            $table->id();

            // Link to users table
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // Personal info
            $table->string('full_name');
            $table->string('email');
            $table->string('address');
            $table->string('phone_number');
            $table->string('ic_number');

            // Education
            $table->string('course');
            $table->date('starting_year');
            $table->date('ending_year');
            $table->decimal('current_gpa', 3, 2);
            $table->integer('study_duration');
            $table->string('subjects');

            // Tutoring experience
            $table->string('tutor_before'); // Yes/No
            $table->string('subjects_taught')->nullable();
            $table->string('teaching_duration')->nullable();
            $table->string('teaching_type')->nullable();

            // Availability
            $table->json('availability')->nullable();
            $table->integer('max_learners')->default(1);

            // Motivation
            $table->text('motivation');
            $table->string('communication_skills');
            $table->integer('confidence_level');

            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tutor_applications');
    }
};
