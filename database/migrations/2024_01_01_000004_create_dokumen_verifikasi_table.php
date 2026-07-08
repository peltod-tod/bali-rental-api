<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_verifikasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('foto_ktp')->nullable();  // path file KTP
            $table->string('foto_sim')->nullable();  // path file SIM
            // Status verifikasi dokumen oleh admin
            $table->enum('status', ['belum_upload', 'menunggu', 'disetujui', 'ditolak'])->default('belum_upload');
            $table->text('catatan')->nullable(); // alasan ditolak dari admin
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_verifikasi');
    }
};
