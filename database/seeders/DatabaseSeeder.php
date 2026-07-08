<?php
namespace Database\Seeders;
use App\Models\User;
use App\Models\Kendaraan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@balirental.com'],
            [
                'nama'     => 'Admin BaliRental',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
                'no_hp'    => '081234567890',
            ]
        );
        User::updateOrCreate(
            ['email' => 'pelanggan@balirental.com'],
            [
                'nama'     => 'Pelanggan Test',
                'password' => Hash::make('pelanggan123'),
                'role'     => 'pelanggan',
                'no_hp'    => '081234567891',
            ]
        );
        $kendaraanList = [
            [
                'nama_kendaraan' => 'Honda PCX 160',
                'jenis'          => 'motor',
                'merk'           => 'Honda',
                'plat_nomor'     => 'DK 1234 AA',
                'harga_sewa'     => 150000,
                'status'         => 'tersedia',
                'deskripsi'      => 'Honda PCX 160 adalah skuter premium yang nyaman untuk perjalanan harian maupun touring di Bali.',
            ],
            [
                'nama_kendaraan' => 'Yamaha NMAX',
                'jenis'          => 'motor',
                'merk'           => 'Yamaha',
                'plat_nomor'     => 'DK 2345 BB',
                'harga_sewa'     => 120000,
                'status'         => 'tersedia',
                'deskripsi'      => 'Yamaha NMAX dengan desain sporty dan bertenaga, cocok untuk keliling Bali.',
            ],
            [
                'nama_kendaraan' => 'Honda Vario 160',
                'jenis'          => 'motor',
                'merk'           => 'Honda',
                'plat_nomor'     => 'DK 3456 CC',
                'harga_sewa'     => 100000,
                'status'         => 'tersedia',
                'deskripsi'      => 'Honda Vario 160 irit bahan bakar dan nyaman untuk perjalanan sehari-hari.',
            ],
            [
                'nama_kendaraan' => 'Yamaha Aerox',
                'jenis'          => 'motor',
                'merk'           => 'Yamaha',
                'plat_nomor'     => 'DK 4567 DD',
                'harga_sewa'     => 110000,
                'status'         => 'tersedia',
                'deskripsi'      => 'Yamaha Aerox tampil sporty dengan performa mesin yang bertenaga.',
            ],
            [
                'nama_kendaraan' => 'Toyota Avanza',
                'jenis'          => 'mobil',
                'merk'           => 'Toyota',
                'plat_nomor'     => 'DK 5678 EE',
                'harga_sewa'     => 350000,
                'status'         => 'tersedia',
                'deskripsi'      => 'Toyota Avanza MPV keluarga yang nyaman untuk wisata bersama di Bali.',
            ],
            [
                'nama_kendaraan' => 'Mitsubishi Xpander',
                'jenis'          => 'mobil',
                'merk'           => 'Mitsubishi',
                'plat_nomor'     => 'DK 6789 FF',
                'harga_sewa'     => 400000,
                'status'         => 'tersedia',
                'deskripsi'      => 'Mitsubishi Xpander desain modern dengan kabin luas untuk perjalanan jauh.',
            ],
            [
                'nama_kendaraan' => 'Honda Brio',
                'jenis'          => 'mobil',
                'merk'           => 'Honda',
                'plat_nomor'     => 'DK 7890 GG',
                'harga_sewa'     => 300000,
                'status'         => 'tersedia',
                'deskripsi'      => 'Honda Brio city car yang lincah dan mudah dikendarai di jalanan Bali.',
            ],
        ];
        foreach ($kendaraanList as $data) {
            Kendaraan::updateOrCreate(
                ['plat_nomor' => $data['plat_nomor']],
                $data
            );
        }
    }
}