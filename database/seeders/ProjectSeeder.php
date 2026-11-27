<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            [
                'slug' => 'reimbursement',
                'title' => 'B2B Sales Reimbursement Web Application',
                'meta' => 'Final Project · PT PLN Icon Plus (2026)',
                'category' => 'reimbursement',
                'category_name' => 'B2B Reimbursement',
                'image' => 'assets/images/projects/reimbursement/Landing Page & Login.png',
                'photo_count' => 8,
                'summary' => 'An internal web-based application designed to digitize and automate the operational expense reimbursement workflow for sales teams at PLN.',
                'description' => '<div style="margin-bottom: 20px;">
        <h5 style="font-size: 15px; color: var(--red); margin-bottom: 8px; font-family: \'Plus Jakarta Sans\', sans-serif; display: flex; align-items: center; gap: 7px;">
          <i class="fa-solid fa-circle-info"></i> Project Overview
        </h5>
        <p style="font-size: 14.5px; line-height: 1.8; color: var(--muted); margin-bottom: 0;">
          An internal web-based application designed to digitize and automate the operational expense reimbursement workflow for sales teams at PLN. The system streamlines the entire lifecycle from initial claim submission to multi-tier managerial approval, eliminating manual paperwork and ensuring transparent financial tracking.
        </p>
      </div>
      
      <div class="modal-desc-box">
        <h5><i class="fa-solid fa-list-check"></i> Key Features</h5>
        <ul>
          <li><strong>Role-Based Access Control (RBAC):</strong> Dedicated dashboards and permission levels tailored for Admin, Manager, and Sales roles.</li>
          <li><strong>End-to-End Reimbursement Workflow:</strong> Enables sales representatives to submit expense claims, while managers review, approve, or reject submissions with feedback notes in real time.</li>
          <li><strong>Digital Signature Integration:</strong> Built-in digital signature verification for managers to authenticate approved expense forms formally.</li>
          <li><strong>Automated PDF Generation:</strong> Instant generation of formal, downloadable reimbursement approval slips and monthly regional financial reports.</li>
          <li><strong>Interactive Analytics & Dashboards:</strong> Visual data summaries powered by dynamic charts displaying monthly expenditures, budget allocations, and submission statuses.</li>
          <li><strong>Document & Receipt Management:</strong> Secure file upload handling (images/PDF) with an in-app preview modal for expense receipts and audit trails.</li>
        </ul>
      </div>

      <div class="modal-desc-box" style="margin-top: 14px;">
        <h5><i class="fa-solid fa-code"></i> Tech Stack & Tools</h5>
        <p style="font-size: 14px; margin-bottom: 0; color: var(--ink); font-weight: 600;">
          PHP Native, MySQL, Tailwind CSS, HTML5, Vanilla JavaScript, Chart.js, Dompdf, Git.
        </p>
      </div>',
                'tags' => ['PHP Native', 'MySQL', 'Tailwind CSS', 'HTML5', 'Vanilla JavaScript', 'Chart.js', 'Dompdf', 'Git'],
                'photos' => [
                    ['src' => 'assets/images/projects/reimbursement/Landing Page & Login.png', 'label' => 'Landing Page & Secure Authentication'],
                    ['src' => 'assets/images/projects/reimbursement/Dashboard Sales.png', 'label' => 'Sales / Telecollection Staff Dashboard'],
                    ['src' => 'assets/images/projects/reimbursement/Dashboard Manager.png', 'label' => 'Manager Approval Dashboard'],
                    ['src' => 'assets/images/projects/reimbursement/Dashboard Admin.png', 'label' => 'System Administrator Dashboard'],
                    ['src' => 'assets/images/projects/reimbursement/Form Pengajuan Reimbursement.png', 'label' => 'Reimbursement Claim Submission Form'],
                    ['src' => 'assets/images/projects/reimbursement/Detail Pengajuan & Bukti Transaksi.png', 'label' => 'Claim Details & Transaction Receipt Verification'],
                    ['src' => 'assets/images/projects/reimbursement/Ekspor Data Pengajuan Reimbursement.png', 'label' => 'Reimbursement Data Export & Query Filtering'],
                    ['src' => 'assets/images/projects/reimbursement/Laporan Bulanan & Ekspor Data.png', 'label' => 'Monthly Financial Reports & PDF Export (Dompdf)'],
                ],
                'groups' => null,
                'sort_order' => 1,
            ],
            [
                'slug' => 'acms',
                'title' => 'Academic Consultant Management System (ACMS)',
                'meta' => 'BNSP Certification Project · Junior Web Programmer (2026)',
                'category' => 'acms',
                'category_name' => 'ACMS Project',
                'image' => 'assets/images/projects/acms/Landing Page & Login.png',
                'photo_count' => 4,
                'summary' => 'An academic advisory platform connecting students and lecturers with self-service consultation booking, schedule management, and multi-user administration.',
                'description' => '<p>Developed as the capstone certification project for the Junior Web Programmer qualification under the Indonesian National Board for Professional Certification (BNSP). ACMS is designed to facilitate and organize academic consultation sessions between university lecturers and students.</p>
      
      <div class="modal-desc-box">
        <h5><i class="fa-solid fa-list-check"></i> Key System Modules & Features</h5>
        <ul>
          <li><strong>Tri-Role User Management:</strong> Dedicated interfaces and permission levels for Administrators, Academic Advisors (Dosen), and Students (Mahasiswa).</li>
          <li><strong>Online Consultation Booking:</strong> Self-service appointment scheduling allowing students to select advisors, available time slots, and consultation topics.</li>
          <li><strong>Schedule & Availability Management:</strong> Tools for lecturers to set consultation hours, confirm or reschedule requests, and provide notes.</li>
          <li><strong>Master Data Administration:</strong> Full administrative management for user credentials, academic departments, and historical advisory records.</li>
        </ul>
      </div>

      <div class="modal-desc-box" style="margin-top: 14px;">
        <h5><i class="fa-solid fa-code"></i> Technical Stack & Implementation</h5>
        <p style="font-size: 13.5px; margin-bottom: 0;">Engineered with PHP backend logic, MySQL relational database management, and clean semantic HTML5, CSS3, and JavaScript ensuring accessible and responsive user experience.</p>
      </div>',
                'tags' => ['PHP', 'MySQL', 'HTML5', 'CSS3', 'JavaScript'],
                'photos' => [
                    ['src' => 'assets/images/projects/acms/Landing Page & Login.png', 'label' => 'System Landing Page & User Login'],
                    ['src' => 'assets/images/projects/acms/Struktur Multi-Role (Admin, Dosen, Mahasiswa).jpg', 'label' => 'Multi-Role Architecture (Admin, Advisor, Student)'],
                    ['src' => 'assets/images/projects/acms/Dashboard Admin.png', 'label' => 'Administrator Management Dashboard'],
                    ['src' => 'assets/images/projects/acms/Fitur Booking Konsultasi & Jadwal.png', 'label' => 'Consultation Booking & Schedule Management'],
                ],
                'groups' => null,
                'sort_order' => 2,
            ],
            [
                'slug' => 'katalog-inovasi',
                'title' => 'Innovation & Research Catalog',
                'meta' => 'Innovation & Research Catalog | Politeknik Negeri Sriwijaya (2025)',
                'category' => 'katalog',
                'category_name' => 'Innovation Catalog',
                'image' => 'assets/images/projects/katalog-inovasi/Landing Page Katalog Inovasi Mahasiswa.png',
                'photo_count' => 6,
                'summary' => 'A web-based catalog platform to display and manage research works and innovation products from Polsri students, organized by field categories such as Information Technology, Engineering, Renewable Energy, and more.',
                'description' => '<div style="margin-bottom: 20px;">
        <h5 style="font-size: 15px; color: var(--red); margin-bottom: 8px; font-family: \'Plus Jakarta Sans\', sans-serif; display: flex; align-items: center; gap: 7px;">
          <i class="fa-solid fa-circle-info"></i> Project Overview
        </h5>
        <p style="font-size: 14.5px; line-height: 1.8; color: var(--muted); margin-bottom: 0;">
          A web-based catalog platform to display and manage research works and innovation products from Polsri students, organized by field categories such as Information Technology, Engineering, Renewable Energy, and more.
        </p>
      </div>

      <div class="modal-desc-box">
        <h5><i class="fa-solid fa-list-check"></i> Key Features</h5>
        <ul>
          <li><strong>Hero Carousel:</strong> Showcasing featured research — click a slide to view a quick summary.</li>
          <li><strong>Browse & Filter Catalog:</strong> Browse and filter the full catalog by category with real-time search.</li>
          <li><strong>Detailed Research Page:</strong> Comprehensive project specification with photo gallery and related works suggestions.</li>
          <li><strong>Catalog Management Dashboard:</strong> Dashboard to add, edit, and delete catalog entries with multi-photo upload.</li>
          <li><strong>Secure Authentication:</strong> Secure login and registration system with CSRF protection.</li>
        </ul>
      </div>

      <div class="modal-desc-box" style="margin-top: 14px;">
        <h5><i class="fa-solid fa-code"></i> Tech & Tools</h5>
        <p style="font-size: 14px; margin-bottom: 0; color: var(--ink); font-weight: 600;">
          PHP · MySQL · JavaScript · HTML · CSS
        </p>
      </div>',
                'tags' => ['PHP', 'MySQL', 'JavaScript', 'HTML', 'CSS'],
                'photos' => [
                    ['src' => 'assets/images/projects/katalog-inovasi/Landing Page Katalog Inovasi Mahasiswa.png', 'label' => 'Hero Carousel & Featured Student Research Showcase'],
                    ['src' => 'assets/images/projects/katalog-inovasi/Daftar Kategori Karya Inovasi.png', 'label' => 'Field Categories Browsing (IT, Engineering, Renewable Energy)'],
                    ['src' => 'assets/images/projects/katalog-inovasi/Detail Informasi.png', 'label' => 'Detailed Research Page with Photo Gallery & Related Works'],
                    ['src' => 'assets/images/projects/katalog-inovasi/Form Ide Inovasi.png', 'label' => 'Catalog Submission Entry & Multi-Photo Upload Form'],
                    ['src' => 'assets/images/projects/katalog-inovasi/Fitur Kelola Data.png', 'label' => 'Dashboard to Add, Edit, and Delete Catalog Entries'],
                    ['src' => 'assets/images/projects/katalog-inovasi/Login & Sign Up.png', 'label' => 'Secure Login & Registration System with CSRF Protection'],
                ],
                'groups' => null,
                'sort_order' => 3,
            ],
            [
                'slug' => 'hemat-laundry',
                'title' => 'Hemat Laundry – Online Laundry Management System',
                'meta' => 'Academic Project · Politeknik Negeri Sriwijaya (2025)',
                'category' => 'hemat-laundry',
                'category_name' => 'Hemat Laundry',
                'image' => 'assets/images/projects/hemat-laundry/Landing Page.png',
                'photo_count' => 14,
                'summary' => 'A multi-role web-based laundry management system with dedicated dashboards for Admin, Cashier, and Customer, featuring real-time order tracking and cost calculation.',
                'description' => '<div style="margin-bottom: 20px;">
        <h5 style="font-size: 15px; color: var(--red); margin-bottom: 8px; font-family: \'Plus Jakarta Sans\', sans-serif; display: flex; align-items: center; gap: 7px;">
          <i class="fa-solid fa-circle-info"></i> Project Overview
        </h5>
        <p style="font-size: 14.5px; line-height: 1.8; color: var(--muted); margin-bottom: 0;">
          A comprehensive web-based laundry management system designed to digitize and streamline the full laundry service workflow — from customer order placement and live cost estimation to cashier billing and admin-level operational oversight. The platform features a multi-role architecture with dedicated dashboards for <strong>Admin</strong>, <strong>Cashier</strong>, and <strong>Customer</strong> users.
        </p>
      </div>

      <div class="modal-desc-box">
        <h5><i class="fa-solid fa-globe"></i> Public Pages (4 Screenshots)</h5>
        <ul>
          <li><strong>Landing Page:</strong> The main public homepage showcasing laundry services, features, and a call-to-action for new customers.</li>
          <li><strong>User Login:</strong> Authentication portal for all user roles to securely access the system.</li>
          <li><strong>Pricelist & Service Catalog:</strong> A publicly browsable catalog displaying available laundry services with pricing details.</li>
          <li><strong>Live Cost Calculator:</strong> An interactive tool allowing customers to estimate laundry costs based on weight and selected services before ordering.</li>
        </ul>
      </div>

      <div class="modal-desc-box" style="margin-top: 14px;">
        <h5><i class="fa-solid fa-user-shield"></i> Admin Dashboard (4 Screenshots)</h5>
        <ul>
          <li><strong>Dashboard Overview:</strong> Centralized analytics panel displaying order statistics, revenue summary, and system-wide metrics.</li>
          <li><strong>Create Order:</strong> Admin-initiated order creation on behalf of walk-in customers.</li>
          <li><strong>Order Management:</strong> Full order lifecycle tracking with status updates, filtering, and management tools.</li>
          <li><strong>Services Catalog Management:</strong> CRUD operations for managing laundry service types, pricing tiers, and catalog visibility.</li>
        </ul>
      </div>

      <div class="modal-desc-box" style="margin-top: 14px;">
        <h5><i class="fa-solid fa-cash-register"></i> Cashier Dashboard (3 Screenshots)</h5>
        <ul>
          <li><strong>Dashboard Overview:</strong> Cashier-specific summary panel showing today\'s pending orders, completed transactions, and queue status.</li>
          <li><strong>Input Order & Calculate Bill:</strong> Order entry interface with automatic bill calculation based on weight, service type, and pricing rules.</li>
          <li><strong>Order Management:</strong> View and manage assigned orders, update payment status, and mark orders as completed.</li>
        </ul>
      </div>

      <div class="modal-desc-box" style="margin-top: 14px;">
        <h5><i class="fa-solid fa-user"></i> Customer Dashboard (3 Screenshots)</h5>
        <ul>
          <li><strong>Dashboard Overview:</strong> Personal dashboard showing active orders, order history, and account summary.</li>
          <li><strong>Place Laundry Order:</strong> Self-service order placement with service selection, weight input, and delivery preferences.</li>
          <li><strong>Track Laundry Order:</strong> Real-time order tracking showing current processing status from pickup to delivery.</li>
        </ul>
      </div>

      <div class="modal-desc-box" style="margin-top: 14px;">
        <h5><i class="fa-solid fa-code"></i> Tech Stack & Tools</h5>
        <p style="font-size: 14px; margin-bottom: 0; color: var(--ink); font-weight: 600;">
          PHP, MySQL, HTML5, CSS3, JavaScript.
        </p>
      </div>',
                'tags' => ['PHP', 'MySQL', 'HTML5', 'CSS3', 'JavaScript'],
                'photos' => [
                    ['src' => 'assets/images/projects/hemat-laundry/Landing Page.png', 'label' => '🌐 Landing Page – Public Homepage'],
                    ['src' => 'assets/images/projects/hemat-laundry/Login User.png', 'label' => '🌐 User Login & Authentication'],
                    ['src' => 'assets/images/projects/hemat-laundry/Pricelist & Catalog.png', 'label' => '🌐 Pricelist & Service Catalog'],
                    ['src' => 'assets/images/projects/hemat-laundry/Live Cost Calculator.png', 'label' => '🌐 Live Cost Calculator'],
                    ['src' => 'assets/images/projects/hemat-laundry/Dashboard Admin.png', 'label' => '👤 Admin – Dashboard Overview'],
                    ['src' => 'assets/images/projects/hemat-laundry/Create Order Admin.png', 'label' => '👤 Admin – Create New Order'],
                    ['src' => 'assets/images/projects/hemat-laundry/Order Management Admin.png', 'label' => '👤 Admin – Order Management'],
                    ['src' => 'assets/images/projects/hemat-laundry/Services Catalog.png', 'label' => '👤 Admin – Services Catalog Management'],
                    ['src' => 'assets/images/projects/hemat-laundry/Dashboard Cashier.png', 'label' => '💼 Cashier – Dashboard Overview'],
                    ['src' => 'assets/images/projects/hemat-laundry/Input Customer Order & Calculate Bill.png', 'label' => '💼 Cashier – Input Order & Calculate Bill'],
                    ['src' => 'assets/images/projects/hemat-laundry/Order Management Cashier.png', 'label' => '💼 Cashier – Order Management'],
                    ['src' => 'assets/images/projects/hemat-laundry/Dashboard Pelanggan.png', 'label' => '🛒 Customer – Dashboard Overview'],
                    ['src' => 'assets/images/projects/hemat-laundry/Order Laundry.png', 'label' => '🛒 Customer – Place Laundry Order'],
                    ['src' => 'assets/images/projects/hemat-laundry/Track Laundry Order.png', 'label' => '🛒 Customer – Track Laundry Order'],
                ],
                'groups' => [
                    [
                        'id' => 'admin',
                        'name' => 'Admin Role',
                        'icon' => 'fa-solid fa-user-shield',
                        'desc' => 'Administrator dashboard with complete operational authority to configure service catalog pricing, create orders on behalf of customers, and oversee all system laundry orders.',
                        'photos' => [
                            ['src' => 'assets/images/projects/hemat-laundry/Dashboard Admin.png', 'label' => 'Admin – Dashboard Overview'],
                            ['src' => 'assets/images/projects/hemat-laundry/Create Order Admin.png', 'label' => 'Admin – Create New Order'],
                            ['src' => 'assets/images/projects/hemat-laundry/Order Management Admin.png', 'label' => 'Admin – Order Management'],
                            ['src' => 'assets/images/projects/hemat-laundry/Services Catalog.png', 'label' => 'Admin – Services Catalog Management'],
                        ],
                    ],
                    [
                        'id' => 'cashier',
                        'name' => 'Cashier Role',
                        'icon' => 'fa-solid fa-cash-register',
                        'desc' => 'Cashier Point of Sale (POS) interface tailored for front-desk staff to input laundry orders, calculate automated billing weights, and manage daily customer transactions.',
                        'photos' => [
                            ['src' => 'assets/images/projects/hemat-laundry/Dashboard Cashier.png', 'label' => 'Cashier – Dashboard Overview'],
                            ['src' => 'assets/images/projects/hemat-laundry/Input Customer Order & Calculate Bill.png', 'label' => 'Cashier – Input Order & Calculate Bill'],
                            ['src' => 'assets/images/projects/hemat-laundry/Order Management Cashier.png', 'label' => 'Cashier – Order Management'],
                        ],
                    ],
                    [
                        'id' => 'customer',
                        'name' => 'Customer Role',
                        'icon' => 'fa-solid fa-user',
                        'desc' => 'Customer portal designed for laundry clients to submit pickup/drop-off orders, select desired laundry packages, and track live order progress from wash to delivery.',
                        'photos' => [
                            ['src' => 'assets/images/projects/hemat-laundry/Dashboard Pelanggan.png', 'label' => 'Customer – Dashboard Overview'],
                            ['src' => 'assets/images/projects/hemat-laundry/Order Laundry.png', 'label' => 'Customer – Place Laundry Order'],
                            ['src' => 'assets/images/projects/hemat-laundry/Track Laundry Order.png', 'label' => 'Customer – Track Laundry Order'],
                        ],
                    ],
                    [
                        'id' => 'public',
                        'name' => 'Public & Landing Pages',
                        'icon' => 'fa-solid fa-globe',
                        'desc' => 'Publicly accessible landing page showcasing promotional information, full price list catalog, real-time live cost calculator, and secure multi-role login portal.',
                        'photos' => [
                            ['src' => 'assets/images/projects/hemat-laundry/Landing Page.png', 'label' => 'Landing Page – Public Homepage'],
                            ['src' => 'assets/images/projects/hemat-laundry/Login User.png', 'label' => 'User Login & Authentication'],
                            ['src' => 'assets/images/projects/hemat-laundry/Pricelist & Catalog.png', 'label' => 'Pricelist & Service Catalog'],
                            ['src' => 'assets/images/projects/hemat-laundry/Live Cost Calculator.png', 'label' => 'Live Cost Calculator'],
                        ],
                    ],
                ],
                'sort_order' => 4,
            ],
        ];

        foreach ($projects as $proj) {
            Project::updateOrCreate(
                ['slug' => $proj['slug']],
                $proj
            );
        }
    }
}
