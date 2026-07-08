<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class KendaraanController extends Controller
{
    public function index()
    {
        $kendaraan = Kendaraan::all();
        $kendaraan->transform(function ($item) {
            if ($item->gambar) {
                $item->gambar = asset('storage/' . $item->gambar);
            }
            return $item;
        });
        return response()->json([
            'success' => true,
            'data'    => $kendaraan,
        ]);
    }
    public function show($id)
    {
        $kendaraan = Kendaraan::find($id);
        if (!$kendaraan) {
            return response()->json([
                'success' => false,
                'message' => 'Kendaraan tidak ditemukan',
            ], 404);
        }
        if ($kendaraan->gambar) {
            $kendaraan->gambar = asset('storage/' . $kendaraan->gambar);
        }
        return response()->json([
            'success' => true,
            'data'    => $kendaraan,
        ]);
    }
    public function adminIndex()
    {
        $kendaraan = Kendaraan::orderBy('created_at', 'desc')->get();
        $kendaraan->transform(function ($item) {
            if ($item->gambar) {
                $item->gambar = asset('storage/' . $item->gambar);
            }
            return $item;
        });
        return response()->json([
            'success' => true,
            'data'    => $kendaraan,
        ]);
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama_kendaraan' => 'required|string|max:100',
            'jenis'          => 'required|in:motor,mobil',
            'merk'           => 'required|string|max:50',
            'plat_nomor'     => 'required|string|max:15|unique:kendaraan',
            'harga_sewa'     => 'required|numeric|min:0',
            'deskripsi'      => 'nullable|string',
            'gambar'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store(
                'kendaraan', 'public'
            );
        }
        $kendaraan = Kendaraan::create([
            'nama_kendaraan' => $request->nama_kendaraan,
            'jenis'          => $request->jenis,
            'merk'           => $request->merk,
            'plat_nomor'     => $request->plat_nomor,
            'harga_sewa'     => $request->harga_sewa,
            'status'         => 'tersedia',
            'deskripsi'      => $request->deskripsi,
            'gambar'         => $gambarPath,
        ]);
        if ($kendaraan->gambar) {
            $kendaraan->gambar = asset('storage/' . $kendaraan->gambar);
        }
        return response()->json([
            'success' => true,
            'message' => 'Kendaraan berhasil ditambahkan',
            'data'    => $kendaraan,
        ], 201);
    }
    public function update(Request $request, $id)
    {
        $kendaraan = Kendaraan::find($id);
        if (!$kendaraan) {
            return response()->json([
                'success' => false,
                'message' => 'Kendaraan tidak ditemukan',
            ], 404);
        }
        $request->validate([
            'nama_kendaraan' => 'required|string|max:100',
            'jenis'          => 'required|in:motor,mobil',
            'merk'           => 'required|string|max:50',
            'plat_nomor'     => 'required|string|max:15|unique:kendaraan,plat_nomor,' . $id,
            'harga_sewa'     => 'required|numeric|min:0',
            'status'         => 'required|in:tersedia,disewa,servis',
            'deskripsi'      => 'nullable|string',
            'gambar'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        if ($request->hasFile('gambar')) {
            if ($kendaraan->gambar) {
                Storage::disk('public')->delete($kendaraan->gambar);
            }
            $kendaraan->gambar = $request->file('gambar')->store(
                'kendaraan', 'public'
            );
        }
        $kendaraan->update([
            'nama_kendaraan' => $request->nama_kendaraan,
            'jenis'          => $request->jenis,
            'merk'           => $request->merk,
            'plat_nomor'     => $request->plat_nomor,
            'harga_sewa'     => $request->harga_sewa,
            'status'         => $request->status,
            'deskripsi'      => $request->deskripsi,
            'gambar'         => $kendaraan->gambar,
        ]);
        if ($kendaraan->gambar) {
            $kendaraan->gambar = asset('storage/' . $kendaraan->gambar);
        }
        return response()->json([
            'success' => true,
            'message' => 'Kendaraan berhasil diperbarui',
            'data'    => $kendaraan,
        ]);
    }
    public function destroy($id)
    {
        $kendaraan = Kendaraan::find($id);
        if (!$kendaraan) {
            return response()->json([
                'success' => false,
                'message' => 'Kendaraan tidak ditemukan',
            ], 404);
        }
        if ($kendaraan->gambar) {
            Storage::disk('public')->delete($kendaraan->gambar);
        }
        $kendaraan->delete();
        return response()->json([
            'success' => true,
            'message' => 'Kendaraan berhasil dihapus',
        ]);
    }
}