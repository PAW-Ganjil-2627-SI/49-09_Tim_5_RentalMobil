<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PaketRental;

class PaketRentalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pakets = [
            [
                'nama_paket'   => 'Hemat Dalam Kota',
                'jenis_paket'  => 'Lepas Kunci',
                'durasi_paket' => '12 Jam',
                'harga'        => 250000,
                'ketentuan'    => 'Wajib menyerahkan KTP & SIM A aktif. Pemakaian khusus area dalam kota. Overtime Rp 35.000/jam.',
            ],
            [
                'nama_paket'   => 'Full Day Bebas',
                'jenis_paket'  => 'Lepas Kunci',
                'durasi_paket' => '24 Jam',
                'harga'        => 350000,
                'ketentuan'    => 'Wajib menyerahkan KTP & SIM A aktif. Belum termasuk BBM, tol, dan parkir. Deposit Rp 200.000 (dikembalikan saat unit kembali).',
            ],
            [
                'nama_paket'   => 'City Tour Nyaman',
                'jenis_paket'  => 'Dengan Sopir',
                'durasi_paket' => '12 Jam',
                'harga'        => 500000,
                'ketentuan'    => 'Sudah termasuk jasa sopir berpengalaman. Belum termasuk BBM, tol, parkir, dan uang makan sopir.',
            ],
            [
                'nama_paket'   => 'Perjalanan Dinas All-In',
                'jenis_paket'  => 'All-In',
                'durasi_paket' => '24 Jam',
                'harga'        => 850000,
                'ketentuan'    => 'Sudah termasuk mobil, sopir, BBM, tol, dan parkir. Berlaku untuk area dalam kota dan sekitar.',
            ],
            [
                'nama_paket'   => 'Sewa Mingguan Bisnis',
                'jenis_paket'  => 'Lepas Kunci',
                'durasi_paket' => 'Mingguan',
                'harga'        => 2100000,
                'ketentuan'    => 'Masa sewa 7 hari penuh. Wajib verifikasi data diri dan alamat domisili. Gratis antar-jemput unit di area kota.',
            ],
        ];

        foreach ($pakets as $paket) {
            PaketRental::updateOrCreate(
                ['nama_paket' => $paket['nama_paket']],
                $paket
            );
        }
    }
}