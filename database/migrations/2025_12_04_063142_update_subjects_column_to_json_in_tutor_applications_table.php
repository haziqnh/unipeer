<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tutor_applications', function (Blueprint $table) {
            $table->json('subjects')->change();
        });
    }

    public function down()
    {
        Schema::table('tutor_applications', function (Blueprint $table) {
            $table->string('subjects')->change();
        });
    }
};

