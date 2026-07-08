<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('kendaraan_id')->constrained('kendaraan')->onDelete('cascade');
            $table->date('tanggal_sewa');
            $table->date('tanggal_kembali');
            $table->decimal('harga_per_hari', 10, 2);
            $table->decimal('total_harga', 10, 2);
            // Status alur: pending → disetujui/ditolak → berjalan → selesai
            $table->enum('status', ['pending', 'ditolak', 'disetujui', 'berjalan', 'selesai'])->default('pending');
            $table->text('catatan')->nullable(); // catatan admin (alasan tolak, dll)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental');
    }
};
