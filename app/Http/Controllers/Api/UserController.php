<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\User;
class UserController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'pelanggan')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($user) {
                return [
                    'id'             => $user->id,
                    'nama'           => $user->nama,
                    'email'          => $user->email,
                    'no_hp'          => $user->no_hp ?? '-',
                    'foto_profil'    => $user->foto_profil
                        ? url('storage/' . $user->foto_profil)
                        : null,
                    'created_at'     => $user->created_at,
                    'total_booking'  => $user->rentals()->count(),
                ];
            });
        return response()->json([
            'success' => true,
            'total'   => $users->count(),
            'data'    => $users,
        ]);
    }
    public function show($id)
    {
        $user = User::where('role', 'pelanggan')->find($id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Pengguna tidak ditemukan',
            ], 404);
        }
        $rentals = $user->rentals()
            ->with('kendaraan')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($rental) {
                return [
                    'id'              => $rental->id,
                    'kendaraan_nama'  => $rental->kendaraan->nama_kendaraan ?? '-',
                    'kendaraan_jenis' => $rental->kendaraan->jenis ?? '-',
                    'kendaraan_gambar'=> $rental->kendaraan->gambar
                        ? url('storage/' . $rental->kendaraan->gambar)
                        : null,
                    'tanggal_sewa'    => $rental->tanggal_sewa,
                    'tanggal_kembali' => $rental->tanggal_kembali,
                    'total_harga'     => $rental->total_harga,
                    'status'          => $rental->status,
                    'created_at'      => $rental->created_at,
                ];
            });
        return response()->json([
            'success' => true,
            'data'    => [
                'id'            => $user->id,
                'nama'          => $user->nama,
                'email'         => $user->email,
                'no_hp'         => $user->no_hp ?? '-',
                'foto_profil'   => $user->foto_profil
                    ? url('storage/' . $user->foto_profil)
                    : null,
                'created_at'    => $user->created_at,
                'total_booking' => $rentals->count(),
                'rentals'       => $rentals,
            ],
        ]);
    }
}