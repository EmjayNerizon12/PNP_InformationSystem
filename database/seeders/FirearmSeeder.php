<?php

namespace Database\Seeders;

use App\Models\Dropdown\Firearm;
use Illuminate\Database\Seeder;

class FirearmSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $firearms = [
            'Glock 17 (9mm)',
            'Glock 19 (9mm)',
            'M1911 Pistol (.45 ACP)',
            'M16A1 Rifle (5.56mm)',
            'M4 Carbine (5.56mm)',
            'M14 Rifle (7.62mm)',
            'Remington 870 Shotgun (12 Gauge)',
            'R4A3 Rifle (5.56mm)',
            'Uzi Submachine Gun (9mm)',
            'MP5 Submachine Gun (9mm)',
        ];

        Firearm::query()->upsert(
            array_map(fn (string $name) => [
                'name' => $name,
                'created_at' => $now,
                'updated_at' => $now,
            ], $firearms),
            ['name'],
            ['updated_at']
        );
    }
}

