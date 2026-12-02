<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'Admin KosKuy',
            'email' => 'admin@koskuy.web.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '08000000000',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}