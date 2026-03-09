<?php

namespace Database\Seeders;

use App\Models\Dropdown\EligibilityType;
use Illuminate\Database\Seeder;

class EligibilityTypeSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $eligibilities = [
            'NAPOLCOM PNP Entrance Examination',
            'NAPOLCOM Police Officer Examination',
            'NAPOLCOM Promotional Examination',
            'Career Service Professional',
            'Career Service Subprofessional',
            'Police Executive Service Eligibility',
            'Bar/Board Eligibility (RA 1080)',
            'Honor Graduate Eligibility (PD 907)',
            'Barangay Official Eligibility',
            'Sanggunian Member Eligibility',
        ];

        EligibilityType::query()->upsert(
            array_map(fn (string $name) => [
                'name' => $name,
                'created_at' => $now,
                'updated_at' => $now,
            ], $eligibilities),
            ['name'],
            ['updated_at']
        );
    }
}

