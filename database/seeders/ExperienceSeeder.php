<?php

namespace Database\Seeders;

use App\Models\Experience;
use Illuminate\Database\Seeder;

class ExperienceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $experiences = [
            [
                'slug' => 'pln',
                'period' => 'July 2026 – December 2026',
                'company' => 'PLN Icon Plus · Palembang, Indonesia',
                'role' => 'Telecollection Intern',
                'summary' => 'During my internship, I was involved in both daily Telecollection activities and technology-related projects to support workflow improvements.',
                'icon' => 'fa-solid fa-bolt',
                'icon_style' => null,
                'photo_count' => 5,
                'button_label' => 'View Details & Photos (5)',
                'button_icon' => 'fa-solid fa-images',
                'certificate_pdf' => 'assets/images/experience/pln/intern-pln-sertif.pdf',
                'certificate_label' => 'View Internship Certificate (PDF)',
                'sections' => [
                    [
                        'title' => 'Daily Responsibilities',
                        'icon' => 'fa-solid fa-list-check',
                        'items' => [
                            'Managed and processed customer data and 20+ invoices using the company’s internal system.',
                            'Handled B2B payment follow-ups through Email and WhatsApp using iCRM.',
                        ],
                    ],
                    [
                        'title' => 'Work Practice Project',
                        'icon' => 'fa-solid fa-laptop-code',
                        'items' => [
                            'Collaborated with a team to identify workflow gaps and limitations in the existing iCRM system used by Staff Telecollection.',
                            'Contributed to developing a website solution based on the identified needs, including prototype and interface design.',
                        ],
                    ],
                    [
                        'title' => 'Thesis Project',
                        'icon' => 'fa-solid fa-graduation-cap',
                        'items' => [
                            'Developed a web-based B2B Sales Reimbursement Application to improve the reimbursement workflow.',
                            'Designed role-based access for Staff Telecollection, Manager, and Finance Admin, with features including reimbursement submission, payment proof upload, approval workflow, status monitoring, financial dashboard, and data export for monthly reporting.',
                        ],
                    ],
                ],
                'photos' => [
                    ['src' => 'assets/images/experience/pln/thesis-project.jpeg', 'label' => '🎓 Thesis Project – B2B Sales Reimbursement Web App Presentation'],
                    ['src' => 'assets/images/experience/pln/work-practice-project.jpeg', 'label' => '💻 Work Practice Project – Website Solution & Prototype Demo with Mentor'],
                    ['src' => 'assets/images/experience/pln/aktivitas-magang-1.jpeg', 'label' => '👥 Internship Activity – B2B Marketing & Sales Event at PLN Icon Plus'],
                    ['src' => 'assets/images/experience/pln/aktivitas-magang-2.jpeg', 'label' => '🏢 Team Gathering – SBU Regional Sumbagsel Telecollection Team'],
                    ['src' => 'assets/images/experience/pln/pln-intern-certificate.png', 'label' => '📜 Official Certificate of Completion – PT PLN Icon Plus'],
                ],
                'description' => '<div style="margin-bottom: 20px;">
        <h5 style="font-size: 15px; color: var(--red); margin-bottom: 8px; font-family: \'Plus Jakarta Sans\', sans-serif; display: flex; align-items: center; gap: 7px;">
          <i class="fa-solid fa-building"></i> Internship Overview
        </h5>
        <p style="font-size: 14.5px; line-height: 1.8; color: var(--muted); margin-bottom: 0;">
          During my internship at <strong>PT PLN Icon Plus</strong> (SBU Regional Sumatera Bagian Selatan), I was actively involved in both daily Telecollection operational workflows and technology-driven development projects to optimize and automate internal team processes.
        </p>
      </div>

      <div class="modal-desc-box">
        <h5><i class="fa-solid fa-list-check"></i> Daily Responsibilities</h5>
        <ul>
          <li>Managed and processed customer data and 20+ invoices using the company’s internal system.</li>
          <li>Handled B2B payment follow-ups through Email and WhatsApp using iCRM.</li>
        </ul>
      </div>

      <div class="modal-desc-box" style="margin-top: 14px;">
        <h5><i class="fa-solid fa-laptop-code"></i> Work Practice Project</h5>
        <ul>
          <li>Collaborated with a team to identify workflow gaps and limitations in the existing iCRM system used by Staff Telecollection.</li>
          <li>Contributed to developing a website solution based on the identified needs, including prototype and interface design.</li>
        </ul>
      </div>

      <div class="modal-desc-box" style="margin-top: 14px;">
        <h5><i class="fa-solid fa-graduation-cap"></i> Thesis Project</h5>
        <ul>
          <li>Developed a web-based <strong>B2B Sales Reimbursement Application</strong> to improve the operational expense reimbursement workflow.</li>
          <li>Designed role-based access for Staff Telecollection, Manager, and Finance Admin, with features including reimbursement submission, payment proof upload, approval workflow, status monitoring, financial dashboard, and data export for monthly reporting.</li>
        </ul>
      </div>

      <div style="margin-top: 20px; display: flex; align-items: center; gap: 10px;">
        <a href="assets/images/experience/pln/intern-pln-sertif.pdf" target="_blank" class="button secondary" style="padding: 10px 18px; font-size: 13.5px;">
          <i class="fa-regular fa-file-pdf"></i> View Internship Certificate (PDF) <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 11px;"></i>
        </a>
      </div>',
                'sort_order' => 1,
            ],
            [
                'slug' => 'dinas',
                'period' => 'January 2022 – April 2022',
                'company' => 'Dinas Tenaga Kerja dan Transmigrasi · Palembang, Indonesia',
                'role' => 'Administrative Assistant Intern',
                'summary' => null,
                'icon' => 'fa-solid fa-briefcase',
                'icon_style' => 'pink-bg',
                'photo_count' => 1,
                'button_label' => 'View Details & PKL Certificate',
                'button_icon' => 'fa-solid fa-file-certificate',
                'certificate_pdf' => 'assets/images/experience/dinas/sertif-magang-dinas.pdf',
                'certificate_label' => 'View PKL Certificate (PDF)',
                'sections' => [
                    [
                        'title' => null,
                        'icon' => null,
                        'items' => [
                            'Processed and managed 20+ incoming and outgoing administrative letters each week.',
                            'Coordinated document distribution across 4 divisions.',
                            'Organized and archived administrative documents to support structured record management.',
                        ],
                    ],
                ],
                'photos' => [
                    ['src' => 'assets/images/experience/dinas/dinas-intern-certificate.png', 'label' => '📜 Vocational Internship Certificate (PKL) – Grade: Excellent'],
                ],
                'description' => '<div style="margin-bottom: 20px;">
        <h5 style="font-size: 15px; color: var(--red); margin-bottom: 8px; font-family: \'Plus Jakarta Sans\', sans-serif; display: flex; align-items: center; gap: 7px;">
          <i class="fa-solid fa-landmark"></i> Internship Overview
        </h5>
        <p style="font-size: 14.5px; line-height: 1.8; color: var(--muted); margin-bottom: 0;">
          Completed the vocational internship program (Praktek Kerja Lapangan / PKL) at <strong>Dinas Tenaga Kerja dan Transmigrasi Provinsi Sumatera Selatan</strong>, achieving the top grade distinction <strong>"Excellent" (Sangat Baik)</strong> for administrative precision, inter-division coordination, and archival excellence.
        </p>
      </div>

      <div class="modal-desc-box">
        <h5><i class="fa-solid fa-list-check"></i> Key Responsibilities & Achievements</h5>
        <ul>
          <li>Processed and managed 20+ incoming and outgoing administrative letters each week.</li>
          <li>Coordinated document distribution across 4 divisions within the agency.</li>
          <li>Organized and archived administrative documents to support structured record management.</li>
        </ul>
      </div>

      <div style="margin-top: 20px; display: flex; align-items: center; gap: 10px;">
        <a href="assets/images/experience/dinas/sertif-magang-dinas.pdf" target="_blank" class="button secondary" style="padding: 10px 18px; font-size: 13.5px;">
          <i class="fa-regular fa-file-pdf"></i> View PKL Certificate (PDF) <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 11px;"></i>
        </a>
      </div>',
                'sort_order' => 2,
            ],
            [
                'slug' => 'simpony',
                'period' => '2023 – 2024',
                'company' => 'UKM SIMPONY · Politeknik Negeri Sriwijaya',
                'role' => 'Staff of Public Relations',
                'summary' => 'As part of the Public Relations team, I contributed to SIMPONY’s promotional activities, digital content, and event documentation.',
                'icon' => 'fa-solid fa-users',
                'icon_style' => 'background: #f0f7ff; color: #2563eb;',
                'photo_count' => 6,
                'button_label' => 'View Details & Photos (6)',
                'button_icon' => 'fa-solid fa-images',
                'certificate_pdf' => 'assets/images/experience/simpony/simpony-sertif.pdf',
                'certificate_label' => 'View UKM SIMPONY Certificate (PDF)',
                'sections' => [
                    [
                        'title' => null,
                        'icon' => null,
                        'items' => [
                            'Created 4 promotional posters and contributed to 2 social media posts for SIMPONY recruitment, reaching approximately 75+ students.',
                            'Supported the promotion of 3+ SIMPONY activities through digital content preparation and event documentation.',
                            'Handled photography, digital publication, and live report updates for Gebyar SIMPONY as part of the Public Relations team.',
                            'Performed as part of the SIMPONY Choir in 2 Politeknik Negeri Sriwijaya graduation ceremonies.',
                        ],
                    ],
                ],
                'photos' => [
                    ['src' => 'assets/images/experience/simpony/gebyar-simpony-1.jpeg', 'label' => '📸 Public Relations Team – Gebyar SIMPONY Event Documentation'],
                    ['src' => 'assets/images/experience/simpony/gebyar-simpony-2.jpeg', 'label' => '🎉 Grand Stage Performance & All Committee Gathering – Gebyar SIMPONY'],
                    ['src' => 'assets/images/experience/simpony/dokumentasi-humas.jpeg', 'label' => '🤝 Public Relations (Humas) Division Coordination & Live Report Team'],
                    ['src' => 'assets/images/experience/simpony/simponys-choir.jpeg', 'label' => '🎵 SIMPONY Choir Vocalist – Polsri Graduation Ceremony & Cultural Attire'],
                    ['src' => 'assets/images/experience/simpony/dokumentasi-latihan.jpeg', 'label' => '🎼 Intensive Choir & Artistic Rehearsal Session at Polsri Hall'],
                    ['src' => 'assets/images/experience/simpony/simpony-sertif.png', 'label' => '📜 Official Certificate – Public Relations Committee Member Gebyar SIMPONY'],
                ],
                'description' => '<div style="margin-bottom: 20px;">
        <h5 style="font-size: 15px; color: var(--red); margin-bottom: 8px; font-family: \'Plus Jakarta Sans\', sans-serif; display: flex; align-items: center; gap: 7px;">
          <i class="fa-solid fa-users"></i> Organizational Overview
        </h5>
        <p style="font-size: 14.5px; line-height: 1.8; color: var(--muted); margin-bottom: 0;">
          As part of the Public Relations team at <strong>UKM SIMPONY (Politeknik Negeri Sriwijaya)</strong>, I contributed to SIMPONY’s promotional activities, digital content creation, and live event documentation.
        </p>
      </div>

      <div class="modal-desc-box">
        <h5><i class="fa-solid fa-list-check"></i> Key Contributions</h5>
        <ul>
          <li><strong>Recruitment Campaigns:</strong> Created 4 promotional posters and contributed to 2 social media posts for SIMPONY recruitment, reaching approximately 75+ students.</li>
          <li><strong>Activity Promotion:</strong> Supported the promotion of 3+ SIMPONY activities through digital content preparation and event documentation.</li>
          <li><strong>Event Documentation & Live Report:</strong> Handled photography, digital publication, and live report updates for Gebyar SIMPONY as part of the Public Relations team.</li>
          <li><strong>Choir Performance:</strong> Performed as part of the SIMPONY Choir in 2 Politeknik Negeri Sriwijaya graduation ceremonies.</li>
        </ul>
      </div>

      <div style="margin-top: 20px; display: flex; align-items: center; gap: 10px;">
        <a href="assets/images/experience/simpony/simpony-sertif.pdf" target="_blank" class="button secondary" style="padding: 10px 18px; font-size: 13.5px;">
          <i class="fa-regular fa-file-pdf"></i> View UKM SIMPONY Certificate (PDF) <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 11px;"></i>
        </a>
      </div>',
                'sort_order' => 3,
            ],
        ];

        foreach ($experiences as $exp) {
            Experience::updateOrCreate(
                ['slug' => $exp['slug']],
                $exp
            );
        }
    }
}
