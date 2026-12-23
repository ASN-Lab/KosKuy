<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        // Jalankan seeder spesifik ini
        $seeder = new \Database\Seeders\DemoAccountsSeeder();
        $seeder->run();
    }

    public function down(): void
    {
        // Kosongin aja
    }
};