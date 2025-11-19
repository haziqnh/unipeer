<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('roles')->insert([
            ['id' => 1, 'name' => 'learner'],
            ['id' => 2, 'name' => 'tutor'],
            ['id' => 3, 'name' => 'admin'],
            ['id' => 4, 'name' => 'super_admin'],
        ]);
    }
}
