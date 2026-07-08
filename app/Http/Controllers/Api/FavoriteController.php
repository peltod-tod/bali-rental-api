<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Kendaraan;
use Illuminate\Http\Request;
class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Favorite::with('kendaraan')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();
        $favorites->transform(function ($item) {
            if ($item->kendaraan && $item->kendaraan->gambar) {
                $item->kendaraan->gambar = url(
                    'storage/' . $item->kendaraan->gambar
                );
            }
            return $item;
        });
        return response()->json([
            'success' => true,
            'data'    => $favorites,
        ]);
    }
    public function toggle(Request $request)
    {
        $request->validate([
            'kendaraan_id' => 'required|exists:kendaraan,id',
        ]);
        $userId      = auth()->id();
        $kendaraanId = $request->kendaraan_id;
        $existing = Favorite::where('user_id', $userId)
            ->where('kendaraan_id', $kendaraanId)
            ->first();
        if ($existing) {
            $existing->delete();
            return response()->json([
                'success'     => true,
                'is_favorited' => false,
                'message'     => 'Kendaraan dihapus dari favorit',
            ]);
        } else {
            Favorite::create([
                'user_id'      => $userId,
                'kendaraan_id' => $kendaraanId,
            ]);
            return response()->json([
                'success'     => true,
                'is_favorited' => true,
                'message'     => 'Kendaraan ditambahkan ke favorit',
            ]);
        }
    }
    public function check($kendaraanId)
    {
        $isFavorited = Favorite::where('user_id', auth()->id())
            ->where('kendaraan_id', $kendaraanId)
            ->exists();
        return response()->json([
            'success'      => true,
            'is_favorited' => $isFavorited,
        ]);
    }
}