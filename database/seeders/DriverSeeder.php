<?php

namespace Database\Seeders;

use App\Models\Driver;
use Illuminate\Database\Seeder;

class DriverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $drivers = [
            [
                'nama' => 'Budi Santoso',
                'nomor_sim' => '890412345678',
                'kontak' => '081234567890',
                'tarif_hari' => 250000,
                'status_aktif' => 'Aktif',
            ],
            [
                'nama' => 'Andi Pratama',
                'nomor_sim' => '910823456789',
                'kontak' => '082198765432',
                'tarif_hari' => 275000,
                'status_aktif' => 'Aktif',
            ],
            [
                'nama' => 'Dedi Kurniawan',
                'nomor_sim' => '871134567890',
                'kontak' => '085711223344',
                'tarif_hari' => 300000,
                'status_aktif' => 'Aktif',
            ],
            [
                'nama' => 'Rizky Hidayat',
                'nomor_sim' => '930245678901',
                'kontak' => '081344556677',
                'tarif_hari' => 250000,
                'status_aktif' => 'Tidak Aktif',
            ],
        ];

        foreach ($drivers as $driver) {
            Driver::updateOrCreate(
                ['nomor_sim' => $driver['nomor_sim']],
                $driver
            );
        }
    }
}
