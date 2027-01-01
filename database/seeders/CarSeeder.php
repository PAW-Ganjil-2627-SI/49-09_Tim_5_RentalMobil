<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cars = [
            [
                'unit' => 'Avanza',
                'nopol' => 'B 1234 ABC',
                'merk' => 'Toyota',
                'tahun' => 2022,
                'transmisi' => 'Manual',
            ],
            [
                'unit' => 'Brio',
                'nopol' => 'B 2345 DEF',
                'merk' => 'Honda',
                'tahun' => 2023,
                'transmisi' => 'Automatic',
            ],
            [
                'unit' => 'Xenia',
                'nopol' => 'D 3456 GHI',
                'merk' => 'Daihatsu',
                'tahun' => 2021,
                'transmisi' => 'Manual',
            ],
            [
                'unit' => 'Innova',
                'nopol' => 'F 4567 JKL',
                'merk' => 'Toyota',
                'tahun' => 2024,
                'transmisi' => 'Automatic',
            ],
            [
                'unit' => 'Ertiga',
                'nopol' => 'B 5678 MNO',
                'merk' => 'Suzuki',
                'tahun' => 2022,
                'transmisi' => 'Manual',
            ],
        ];

        foreach ($cars as $car) {
            Car::updateOrCreate(
                ['nopol' => $car['nopol']],
                $car
            );
        }
    }
}
