<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Http\Request;
class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::with(['user', 'kendaraan'])
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();
        return response()->json([
            'success' => true,
            'data'    => $rentals,
        ]);
    }
    public function store(Request $request)
    {
        $request->validate([
            'kendaraan_id'    => 'required|exists:kendaraan,id',
            'tanggal_sewa'    => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_sewa',
        ]);
        $kendaraan = Kendaraan::findOrFail($request->kendaraan_id);
        if ($kendaraan->status !== 'tersedia') {
            return response()->json([
                'success' => false,
                'message' => 'Kendaraan tidak tersedia',
            ], 422);
        }
        $tanggalSewa    = Carbon::parse($request->tanggal_sewa);
        $tanggalKembali = Carbon::parse($request->tanggal_kembali);
        $jumlahHari     = $tanggalSewa->diffInDays($tanggalKembali);
        $totalHarga     = $jumlahHari * $kendaraan->harga_sewa;
        $rental = Rental::create([
            'user_id'         => auth()->id(),
            'kendaraan_id'    => $request->kendaraan_id,
            'tanggal_sewa'    => $request->tanggal_sewa,
            'tanggal_kembali' => $request->tanggal_kembali,
            'harga_per_hari'  => $kendaraan->harga_sewa,
            'total_harga'     => $totalHarga,
            'status'          => 'pending',
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil dibuat',
            'data'    => $rental->load(['user', 'kendaraan']),
        ], 201);
    }
    public function adminIndex()
    {
        $rentals = Rental::with(['user', 'kendaraan'])
            ->orderBy('created_at', 'desc')
            ->get();
        return response()->json([
            'success' => true,
            'data'    => $rentals,
        ]);
    }
    public function adminUpdate(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak,berjalan,selesai',
        ]);
        $rental = Rental::with(['user', 'kendaraan'])->findOrFail($id);
        $rental->update(['status' => $request->status]);
        return response()->json([
            'success' => true,
            'message' => 'Status booking berhasil diperbarui',
            'data'    => $rental->fresh(['user', 'kendaraan']),
        ]);
    }
}