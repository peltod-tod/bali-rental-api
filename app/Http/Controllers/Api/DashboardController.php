<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\Rental;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
class DashboardController extends Controller
{
    public function index()
    {
        try {
            $totalKendaraan = Kendaraan::count();
            $totalBooking   = Rental::count();
            $totalPengguna  = User::where('role', 'pelanggan')->count();
            $totalPending   = Rental::where('status', 'pending')->count();
            $bookingBulanan = [];
            $monthNames = [
                1 => 'Jan', 2 => 'Feb', 3 => 'Mar',
                4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
                7 => 'Jul', 8 => 'Agu', 9 => 'Sep',
                10 => 'Okt', 11 => 'Nov', 12 => 'Des',
            ];
            for ($i = 5; $i >= 0; $i--) {
                $bulan = Carbon::now()->subMonths($i);
                $jumlah = Rental::whereYear('created_at', $bulan->year)
                    ->whereMonth('created_at', $bulan->month)
                    ->count();
                $bookingBulanan[] = [
                    'bulan'  => $monthNames[$bulan->month],
                    'jumlah' => $jumlah,
                ];
            }
            $bookingTerbaru = Rental::with(['user', 'kendaraan'])
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get()
                ->map(function ($rental) {
                    return [
                        'id'              => $rental->id,
                        'user_nama'       => $rental->user->nama ?? '-',
                        'kendaraan_nama'  => $rental->kendaraan->nama_kendaraan ?? '-',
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
                    'statistik' => [
                        'total_kendaraan' => $totalKendaraan,
                        'total_booking'   => $totalBooking,
                        'total_pengguna'  => $totalPengguna,
                        'total_pending'   => $totalPending,
                    ],
                    'booking_bulanan' => $bookingBulanan,
                    'booking_terbaru' => $bookingTerbaru,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat dashboard: ' . $e->getMessage(),
            ], 500);
        }
    }
}