<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kendaraan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kendaraan', 100);
            $table->string('jenis', 50); // motor / mobil
            $table->string('merk', 50)->nullable();
            $table->string('plat_nomor', 15)->unique();
            $table->decimal('harga_sewa', 10, 2); // harga per hari
            $table->enum('status', ['tersedia', 'disewa', 'servis'])->default('tersedia');
            $table->text('deskripsi')->nullable();
            $table->string('gambar')->nullable(); // path ke file gambar
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kendaraan');
    }
};
