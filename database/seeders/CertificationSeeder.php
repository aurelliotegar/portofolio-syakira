<?php

namespace Database\Seeders;

use App\Models\Certification;
use Illuminate\Database\Seeder;

class CertificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $certifications = [
            [
                'title' => 'Junior Web Programmer',
                'badge' => 'BNSP Professional Certification',
                'issuer' => 'Badan Nasional Sertifikasi Profesi (BNSP) & LSP Polsri',
                'year' => '2026',
                'image' => 'assets/images/certificates/bnsp-junior-web-programmer.png',
                'pdf_path' => 'assets/certificates/bnsp-junior-web-programmer.pdf',
                'sort_order' => 1,
            ],
            [
                'title' => 'Associate Data Scientist + Python',
                'badge' => 'National Training (31 Hours)',
                'issuer' => 'KOMDIGI · Digital Talent Scholarship (DTS)',
                'year' => '2026',
                'image' => 'assets/images/certificates/associate-data-scientist-python.png',
                'pdf_path' => 'assets/certificates/associate-data-scientist-python.pdf',
                'sort_order' => 2,
            ],
            [
                'title' => 'Data Analytics Essentials',
                'badge' => 'International Credential',
                'issuer' => 'Cisco Networking Academy',
                'year' => '2026',
                'image' => 'assets/images/certificates/cisco-data-analytics-essentials.png',
                'pdf_path' => 'assets/certificates/cisco-data-analytics-essentials.pdf',
                'sort_order' => 3,
            ],
            [
                'title' => 'EF SET English Certificate',
                'badge' => 'Score 62/100 · C1 Advanced',
                'issuer' => 'EF Standard English Test (EF SET)',
                'year' => '2026',
                'image' => 'assets/images/certificates/ef-set-english-c1-advanced.png',
                'pdf_path' => 'assets/certificates/ef-set-english-c1-advanced.pdf',
                'sort_order' => 4,
            ],
            [
                'title' => 'Assistant Web Developer',
                'badge' => 'National Training (11.5 Hours)',
                'issuer' => 'KOMDIGI · Digital Talent Scholarship (DTS)',
                'year' => '2026',
                'image' => 'assets/images/certificates/assistant-web-developer-komdigi.png',
                'pdf_path' => 'assets/certificates/assistant-web-developer-komdigi.pdf',
                'sort_order' => 5,
            ],
            [
                'title' => 'Introduction to Data Science',
                'badge' => 'Micro Skill Training',
                'issuer' => 'KOMDIGI · Digital Literacy Development Center',
                'year' => '2026',
                'image' => 'assets/images/certificates/pengenalan-data-science-komdigi.png',
                'pdf_path' => 'assets/certificates/pengenalan-data-science-komdigi.pdf',
                'sort_order' => 6,
            ],
            [
                'title' => 'Microsoft Excel Training',
                'badge' => 'Practical Training (3 Hours)',
                'issuer' => 'Radhiant Academy',
                'year' => '2026',
                'image' => 'assets/images/certificates/microsoft-excel-radhiant-academy.png',
                'pdf_path' => 'assets/certificates/microsoft-excel-radhiant-academy.pdf',
                'sort_order' => 7,
            ],
            [
                'title' => 'Vocational Competency (TKJ)',
                'badge' => 'KKNI Level II · Competent',
                'issuer' => 'SMK Negeri 02 Palembang & CV. Istana Komputer',
                'year' => '2023',
                'image' => 'assets/images/certificates/ujikom-teknik-komputer-jaringan.png',
                'pdf_path' => 'assets/certificates/ujikom-teknik-komputer-jaringan.pdf',
                'sort_order' => 8,
            ],
        ];

        foreach ($certifications as $cert) {
            Certification::updateOrCreate(
                ['title' => $cert['title'], 'issuer' => $cert['issuer']],
                $cert
            );
        }
    }
}
