<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    protected $table = 'kendaraan';

    protected $fillable = [
        'nama_kendaraan',
        'jenis',
        'merk',
        'plat_nomor',
        'harga_sewa',
        'status',
        'deskripsi',
        'gambar',
    ];

public function favorites()
{
    return $this->hasMany(Favorite::class);
}

    public function rentals()
    {
        return $this->hasMany(Rental::class, 'kendaraan_id');
    }

    public function isTersedia(): bool
    {
        return $this->status === 'tersedia';
    }
}
