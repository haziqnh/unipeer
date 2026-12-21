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
        Schema::create('linked_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('provider');                  // 'google'
            $table->string('provider_user_id');          // Google "sub"
            $table->string('provider_email')->nullable();
            $table->text('access_token');                // encrypted by the model cast
            $table->text('refresh_token')->nullable();   // encrypted too
            $table->timestamp('token_expires_at')->nullable();
            $table->text('scopes')->nullable();
            $table->timestamps();

            $table->unique(['provider', 'provider_user_id']); // one Google account -> one UNIPeer user
            $table->unique(['user_id', 'provider']);          // one Google account per user
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('linked_accounts');
    }
};
