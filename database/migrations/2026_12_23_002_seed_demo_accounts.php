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
        if (app()->runningUnitTests()) {
            return;
        }

        // Panggil DatabaseSeeder yang sudah ada di repo
        // DatabaseSeeder ini akan memanggil UserSeeder, AdminSeeder, dst
        $seeder = new \Database\Seeders\DatabaseSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kosongin aja atau lagi rollback
    }
};