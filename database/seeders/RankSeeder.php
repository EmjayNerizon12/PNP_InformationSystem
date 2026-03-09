<?php

namespace Database\Seeders;

use App\Models\Dropdown\Rank;
use Illuminate\Database\Seeder;

class RankSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $ranks = [
            'Police General',
            'Police Lieutenant General',
            'Police Major General',
            'Police Brigadier General',
            'Police Colonel',
            'Police Lieutenant Colonel',
            'Police Major',
            'Police Captain',
            'Police Lieutenant',
            'Police Executive Master Sergeant',
            'Police Chief Master Sergeant',
            'Police Senior Master Sergeant',
            'Police Master Sergeant',
            'Police Staff Sergeant',
            'Police Corporal',
            'Patrolman/Patrolwoman',
        ];

        Rank::query()->upsert(
            array_map(fn (string $name) => [
                'name' => $name,
                'created_at' => $now,
                'updated_at' => $now,
            ], $ranks),
            ['name'],
            ['updated_at']
        );
    }
}

