<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@koskuy.web.id'],
            [
                'name' => 'Admin KosKuy',
                'password' => Hash::make('password123'),
                'phone' => '08111111111',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'owner@koskuy.id'],
            [
                'name' => 'Hendra Wijaya',
                'password' => Hash::make('owner123'),
                'phone' => '08978889402',
                'role' => 'owner',
                'bank_name' => 'BCA',
                'bank_number' => '1234567890',
                'bank_holder' => 'Hendra Wijaya',
            ]
        );

        User::updateOrCreate(
            ['email' => 'seller@koskuy.id'],
            [
                'name' => 'Nadia Puspitasari',
                'password' => Hash::make('seller123'),
                'phone' => '081234567890',
                'role' => 'seller',
                'bank_name' => 'BRI',
                'bank_number' => '0987654321',
                'bank_holder' => 'Nadia Puspitasari',
            ]
        );

        User::updateOrCreate(
            ['email' => 'asn.labs1210@gmail.com'],
            [
                'name' => 'Aldiyan Setyo Nugroho',
                'password' => Hash::make('student123'),
                'phone' => '0895326651161',
                'role' => 'student',
            ]
        );

        User::updateOrCreate(
            ['email' => 'refasya.audrey.mukhni@students.untidar.ac.id'],
            [
                'name' => 'Refasya Audrey M',
                'password' => Hash::make('student123'),
                'phone' => '085260851563',
                'role' => 'student',
            ]
        );

        User::updateOrCreate(
            ['email' => 'mahasiswa@koskuy.id'],
            [
                'name' => 'Rangga Pratama',
                'password' => Hash::make('mahasiswa123'),
                'phone' => '081377889402',
                'role' => 'student',
            ]
        );

        // Akun tambahan untuk data arsip marketplace production.
        User::updateOrCreate(
            ['email' => 'asnii@koskuy.id'],
            [
                'name' => 'asnii',
                'password' => Hash::make('owner123'),
                'phone' => '0895326751161',
                'role' => 'owner',
            ]
        );

        User::updateOrCreate(
            ['email' => 'kkn@koskuy.id'],
            [
                'name' => 'KKN',
                'password' => Hash::make('owner123'),
                'phone' => '08133107346543',
                'role' => 'owner',
            ]
        );

        User::updateOrCreate(
            ['email' => 'kopi@koskuy.id'],
            [
                'name' => 'Kopi',
                'password' => Hash::make('seller123'),
                'phone' => '081345346345',
                'role' => 'seller',
                'bank_name' => 'DANA',
                'bank_number' => '081345346345',
                'bank_holder' => 'Kopi',
            ]
        );

        User::updateOrCreate(
            ['email' => 'musa@koskuy.id'],
            [
                'name' => 'musa',
                'password' => Hash::make('mahasiswa123'),
                'phone' => '081200000000',
                'role' => 'student',
            ]
        );
    }
}
