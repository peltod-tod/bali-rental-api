<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');
            $table->foreignId('kendaraan_id')
                  ->constrained('kendaraan')
                  ->onDelete('cascade');
            $table->timestamps();

            // Satu user hanya bisa favorite satu kendaraan sekali
            $table->unique(['user_id', 'kendaraan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};