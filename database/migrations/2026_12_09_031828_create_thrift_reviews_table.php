<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('thrift_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('thrift_id')->constrained('thrift_products')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating'); // 1 - 5
            $table->text('comment')->nullable();
            $table->timestamps();

            $table->unique(['thrift_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('thrift_reviews');
    }
};