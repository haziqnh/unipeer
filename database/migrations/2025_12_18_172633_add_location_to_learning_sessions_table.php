<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('learning_sessions', function (Blueprint $table) {
            $table->string('location')->nullable()->after('ending_time');
        });
    }

    public function down()
    {
        Schema::table('learning_sessions', function (Blueprint $table) {
            $table->dropColumn('location');
        });
    }
};
