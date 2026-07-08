<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DokumenVerifikasi extends Model
{
    protected $table = 'dokumen_verifikasi';
    protected $fillable = [
        'user_id',
        'foto_ktp',
        'foto_sim',
        'status',
        'catatan',
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
