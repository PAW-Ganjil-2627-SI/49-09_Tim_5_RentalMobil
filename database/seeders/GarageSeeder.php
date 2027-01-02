<?php

namespace Database\Seeders;

use App\Models\Garage;
use Illuminate\Database\Seeder;

class GarageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $garages = [
            [
                'name' => 'Bengkel Jaya Motor',
                'location' => 'Jl. Sudirman No. 45, Jakarta Pusat',
                'contact_number' => '081234567890',
                'service_type' => 'repair',
            ],
            [
                'name' => 'Auto Care Center',
                'location' => 'Jl. Gatot Subroto No. 12, Bandung',
                'contact_number' => '082198765432',
                'service_type' => 'maintenance',
            ],
            [
                'name' => 'Tire Service Express',
                'location' => 'Jl. Ahmad Yani No. 88, Surabaya',
                'contact_number' => '085711223344',
                'service_type' => 'tire_service',
            ],
            [
                'name' => 'Sparkle Car Wash',
                'location' => 'Jl. Malioboro No. 21, Yogyakarta',
                'contact_number' => '081344556677',
                'service_type' => 'car_wash',
            ],
            [
                'name' => 'Prima Auto Workshop',
                'location' => 'Jl. Pemuda No. 9, Semarang',
                'contact_number' => '087855667788',
                'service_type' => 'maintenance',
            ],
        ];

        foreach ($garages as $garage) {
            Garage::updateOrCreate(
                ['name' => $garage['name']],
                $garage
            );
        }
    }
}