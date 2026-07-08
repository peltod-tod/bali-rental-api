<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\DokumenVerifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class DokumenController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'foto_ktp' => 'required|image|mimes:jpg,jpeg,png|max:3072', 
            'foto_sim' => 'required|image|mimes:jpg,jpeg,png|max:3072',
        ]);
        $user = $request->user();
        $dokumen = DokumenVerifikasi::firstOrNew(['user_id' => $user->id]);
        if ($dokumen->foto_ktp) {
            Storage::disk('public')->delete($dokumen->foto_ktp);
        }
        if ($dokumen->foto_sim) {
            Storage::disk('public')->delete($dokumen->foto_sim);
        }
        $pathKtp = $request->file('foto_ktp')->store('dokumen', 'public');
        $pathSim = $request->file('foto_sim')->store('dokumen', 'public');
        $dokumen->fill([
            'user_id'  => $user->id,
            'foto_ktp' => $pathKtp,
            'foto_sim' => $pathSim,
            'status'   => 'menunggu',
            'catatan'  => null,
        ])->save();
        return response()->json([
            'success' => true,
            'message' => 'Dokumen berhasil diupload, menunggu verifikasi admin',
            'dokumen' => $dokumen,
        ], 201);
    }
    /**
     * LIHAT STATUS DOKUMEN MILIK USER YANG LOGIN (pelanggan)
     * GET /api/dokumen
     */
    public function status(Request $request)
    {
        $dokumen = DokumenVerifikasi::where('user_id', $request->user()->id)->first();
        if (!$dokumen) {
            return response()->json([
                'success' => true,
                'status'  => 'belum_upload',
                'dokumen' => null,
            ]);
        }
        return response()->json([
            'success' => true,
            'dokumen' => $dokumen,
        ]);
    }
    /**
     * SEMUA DOKUMEN YANG PERLU DIVERIFIKASI (admin)
     * GET /api/admin/dokumen
     * Bisa filter: ?status=menunggu
     */
    public function adminIndex(Request $request)
    {
        $query = DokumenVerifikasi::with('user');
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        $dokumen = $query->orderBy('updated_at', 'desc')->get();
        return response()->json([
            'success' => true,
            'dokumen' => $dokumen,
        ]);
    }
    /**
     * VERIFIKASI DOKUMEN (admin)
     * PUT /api/admin/dokumen/{id}
     * Kirim: status = disetujui / ditolak, catatan (wajib jika ditolak)
     */
    public function verifikasi(Request $request, $id)
    {
        $request->validate([
            'status'  => 'required|in:disetujui,ditolak',
            'catatan' => 'nullable|string',
        ]);
        $dokumen = DokumenVerifikasi::with('user')->find($id);
        if (!$dokumen) {
            return response()->json([
                'success' => false,
                'message' => 'Dokumen tidak ditemukan',
            ], 404);
        }
        $dokumen->update([
            'status'  => $request->status,
            'catatan' => $request->catatan,
        ]);
        $pesanStatus = $request->status === 'disetujui'
            ? 'Dokumen berhasil diverifikasi'
            : 'Dokumen ditolak';
        return response()->json([
            'success' => true,
            'message' => $pesanStatus,
            'dokumen' => $dokumen->fresh('user'),
        ]);
    }
}
