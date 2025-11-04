<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Booking\Infrastructure\Models\SpaceModel;
use Illuminate\Support\Str;

class SpaceSeeder extends Seeder
{
    public function run(): void
    {
        $spaces = [
            [
                'id' => Str::uuid()->toString(),
                'name' => 'Sala de Reuniones A',
                'capacity' => 8,
                'price_per_hour' => 25.00,
            ],
            [
                'id' => Str::uuid()->toString(),
                'name' => 'Oficina Privada 1',
                'capacity' => 4,
                'price_per_hour' => 15.00,
            ],
            [
                'id' => Str::uuid()->toString(),
                'name' => 'Sala de Conferencias',
                'capacity' => 20,
                'price_per_hour' => 50.00,
            ],
            [
                'id' => Str::uuid()->toString(),
                'name' => 'Espacio Coworking Abierto',
                'capacity' => 30,
                'price_per_hour' => 10.00,
            ],
            [
                'id' => Str::uuid()->toString(),
                'name' => 'Cabina Telefónica',
                'capacity' => 1,
                'price_per_hour' => 5.00,
            ],
        ];

        foreach ($spaces as $space) {
            SpaceModel::create($space);
        }

        $this->command->info('✓ 5 espacios creados');
    }
}