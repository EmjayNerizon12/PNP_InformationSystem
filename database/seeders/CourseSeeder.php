<?php

namespace Database\Seeders;

use App\Models\Dropdown\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $courses = [
            'Public Safety Basic Recruit Course (PSBRC)',
            'Public Safety Junior Leadership Course (PSJLC)',
            'Public Safety Senior Leadership Course (PSSLC)',
            'Public Safety Officers Basic Course (PSOBC)',
            'Public Safety Officers Advanced Course (PSOAC)',
            'Public Safety Officers Senior Executive Course (PSOSEC)',
            'Criminal Investigation Course (CIC)',
            'Drug Enforcement Course',
            'Intelligence Officers Course',
            'Cybercrime Investigation and Digital Forensics Course',
            'SWAT Operations Course',
            'Hostage Negotiation Course',
            'Scene of the Crime Operations (SOCO) Course',
            'Traffic Management and Accident Investigation Course',
            'Bomb Detection and Disposal Course',
            'Maritime Law Enforcement Course',
            'Women and Children Protection Desk Course',
            'Police Community Relations Course',
            'Crisis Intervention and Stress Management Course',
            'Human Rights-Based Policing Course',
            'Anti-Kidnapping and Crisis Response Course',
            'Counter-Terrorism Operations Course',
            'Special Action Force Operations Course',
            'K-9 Handling and Explosives Detection Course',
            'Sniper/Marksman Course',
            'Close Quarter Battle (CQB) Course',
            'Motorcycle Patrol Operations Course',
            'Highway Patrol Operations Course',
            'Internal Security Operations Course',
            'Financial Crime Investigation Course',
            'Case Build-Up and Evidence Handling Course',
            'Interview and Interrogation Techniques Course',
            'Crime Prevention Through Environmental Design (CPTED) Course',
            'Airport Security and Aviation Policing Course',
            'Tactical Combat Casualty Care (TCCC) for Police Course',
            'Basic Disaster Response and Search and Rescue Course',
            'Cyber Threat Intelligence and OSINT Course',
            'Information Technology Security and Incident Response Course',
            'Community Anti-Drug Advocacy Course',
            'Juvenile Justice and Child Protection Course',
            'Gender Sensitivity and VAWC Response Course',
            'PNP Maritime Operations and Small Boat Handling Course',
            'Police Communication and Radio Procedures Course',
            'Crowd Management and Civil Disturbance Control Course',
            'VIP Security and Protective Operations Course',
        ];

        Course::query()->upsert(
            array_map(fn (string $name) => [
                'name' => $name,
                'created_at' => $now,
                'updated_at' => $now,
            ], $courses),
            ['name'],
            ['updated_at']
        );
    }
}
