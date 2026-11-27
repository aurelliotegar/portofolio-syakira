<?php

namespace Database\Seeders;

use App\Models\Education;
use Illuminate\Database\Seeder;

class EducationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $educations = [
            [
                'institution' => 'Politeknik Negeri Sriwijaya',
                'degree' => 'Informatics Management',
                'period' => '2023 – 2026',
                'location' => 'Palembang, Indonesia',
                'gpa' => '3.63 / 4.00',
                'description' => 'Studied Informatics Management with a focus on applying information technology to support organizational and business processes. Developed practical experience in web development, data management, and information systems through academic projects.',
                'areas_of_interest' => [
                    'Web Development',
                    'Data Analytics',
                    'UI/UX Design',
                    'Information Technology',
                ],
                'sort_order' => 1,
            ],
        ];

        foreach ($educations as $edu) {
            Education::updateOrCreate(
                ['institution' => $edu['institution']],
                $edu
            );
        }
    }
}
