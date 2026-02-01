<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'university_id' => '1', // student
                'role' => 'student',
                'department' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'university_id' => '2', // staff
                'role' => 'staff',
                'department' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'university_id' => '3', // admin
                'role' => 'admin',
                'department' => 'College of Information and Business Management',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'university_id' => '4', // president
                'role' => 'president',
                'department' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
