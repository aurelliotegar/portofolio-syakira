// Mobile navigation
const menuToggle = document.getElementById('menuToggle');
const navLinks = document.getElementById('navLinks');
menuToggle.addEventListener('click', () => navLinks.classList.toggle('open'));
document.querySelectorAll('.nav-link').forEach(link => {
  link.addEventListener('click', () => navLinks.classList.remove('open'));
});

// Highlight menu item according to currently visible section
const sections = document.querySelectorAll('main section[id]');
const navItems = document.querySelectorAll('.nav-link');
const sectionObserver = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      navItems.forEach(item => item.classList.toggle('active', item.getAttribute('href') === `#${entry.target.id}`));
    }
  });
}, { rootMargin: '-35% 0px -55% 0px' });
sections.forEach(section => sectionObserver.observe(section));

// Dark / light mode
const themeToggle = document.getElementById('themeToggle');
themeToggle.addEventListener('click', () => {
  document.body.classList.toggle('dark');
  const isDark = document.body.classList.contains('dark');
  themeToggle.innerHTML = isDark ? '<i class="fa-regular fa-sun"></i>' : '<i class="fa-regular fa-moon"></i>';
  localStorage.setItem('portfolio-theme', isDark ? 'dark' : 'light');
});
if (localStorage.getItem('portfolio-theme') === 'dark') {
  document.body.classList.add('dark');
  themeToggle.innerHTML = '<i class="fa-regular fa-sun"></i>';
}

// Scroll reveal animations
const revealObserver = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('visible');
      revealObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.12 });
document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

// Project filtering and search
const filters = document.querySelectorAll('.filter');
const projectCards = document.querySelectorAll('.project-card');
const searchInput = document.getElementById('projectSearch');
const resultCount = document.getElementById('resultCount');
const emptyState = document.getElementById('emptyState');
let activeFilter = 'all';
function filterProjects() {
  const keyword = searchInput.value.toLowerCase().trim();
  let shown = 0;
  projectCards.forEach(card => {
    const matchesCategory = activeFilter === 'all' || card.dataset.category === activeFilter;
    const matchesSearch = card.dataset.title.toLowerCase().includes(keyword) || card.innerText.toLowerCase().includes(keyword);
    const visible = matchesCategory && matchesSearch;
    card.style.display = visible ? '' : 'none';
    if (visible) shown++;
  });
  resultCount.textContent = `Showing ${shown} of ${projectCards.length} projects`;
  emptyState.hidden = shown !== 0;
}
filters.forEach(button => button.addEventListener('click', () => {
  filters.forEach(item => item.classList.remove('active'));
  button.classList.add('active');
  activeFilter = button.dataset.filter;
  filterProjects();
}));
searchInput.addEventListener('input', filterProjects);

// Copy email to clipboard
document.querySelectorAll('.copy-email').forEach(button => {
  button.addEventListener('click', async () => {
    try {
      await navigator.clipboard.writeText(button.dataset.email);
      button.innerHTML = '<i class="fa-solid fa-check"></i> Copied';
      setTimeout(() => button.innerHTML = '<i class="fa-regular fa-copy"></i> Copy', 1600);
    } catch {
      alert('Please copy the email address manually.');
    }
  });
});

// CV Dropdown (click / touch handler)
const cvDropdown = document.querySelector('.cv-dropdown');
const cvDropdownBtn = document.getElementById('cvDropdownBtn');
if (cvDropdownBtn && cvDropdown) {
  cvDropdownBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    cvDropdown.classList.toggle('open');
  });
  document.addEventListener('click', () => {
    cvDropdown.classList.remove('open');
  });
}

// Back to top button and footer year
const backToTop = document.getElementById('backToTop');
window.addEventListener('scroll', () => backToTop.classList.toggle('show', window.scrollY > 450));
backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
document.getElementById('year').textContent = new Date().getFullYear();

// =========================================================
// PROJECT DATA & MODAL CONTENT (ENGLISH)
// =========================================================
const projectsData = {
  'reimbursement': {
    meta: 'Final Project · PT PLN Icon Plus (2026)',
    title: 'B2B Sales Reimbursement Web Application',
    tags: ['PHP Native', 'MySQL', 'Tailwind CSS', 'HTML5', 'Vanilla JavaScript', 'Chart.js', 'Dompdf', 'Git'],
    photos: [
      { src: 'assets/images/projects/reimbursement/Landing Page & Login.png', label: 'Landing Page & Secure Authentication' },
      { src: 'assets/images/projects/reimbursement/Dashboard Sales.png', label: 'Sales / Telecollection Staff Dashboard' },
      { src: 'assets/images/projects/reimbursement/Dashboard Manager.png', label: 'Manager Approval Dashboard' },
      { src: 'assets/images/projects/reimbursement/Dashboard Admin.png', label: 'System Administrator Dashboard' },
      { src: 'assets/images/projects/reimbursement/Form Pengajuan Reimbursement.png', label: 'Reimbursement Claim Submission Form' },
      { src: 'assets/images/projects/reimbursement/Detail Pengajuan & Bukti Transaksi.png', label: 'Claim Details & Transaction Receipt Verification' },
      { src: 'assets/images/projects/reimbursement/Ekspor Data Pengajuan Reimbursement.png', label: 'Reimbursement Data Export & Query Filtering' },
      { src: 'assets/images/projects/reimbursement/Laporan Bulanan & Ekspor Data.png', label: 'Monthly Financial Reports & PDF Export (Dompdf)' }
    ],
    description: `
      <div style="margin-bottom: 20px;">
        <h5 style="font-size: 15px; color: var(--red); margin-bottom: 8px; font-family: 'Plus Jakarta Sans', sans-serif; display: flex; align-items: center; gap: 7px;">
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
      </div>
    `
  },
  'acms': {
    meta: 'BNSP Certification Project · Junior Web Programmer (2026)',
    title: 'Academic Consultant Management System (ACMS)',
    tags: ['PHP', 'MySQL', 'HTML5', 'CSS3', 'JavaScript'],
    photos: [
      { src: 'assets/images/projects/acms/Landing Page & Login.png', label: 'System Landing Page & User Login' },
      { src: 'assets/images/projects/acms/Struktur Multi-Role (Admin, Dosen, Mahasiswa).jpg', label: 'Multi-Role Architecture (Admin, Advisor, Student)' },
      { src: 'assets/images/projects/acms/Dashboard Admin.png', label: 'Administrator Management Dashboard' },
      { src: 'assets/images/projects/acms/Fitur Booking Konsultasi & Jadwal.png', label: 'Consultation Booking & Schedule Management' }
    ],
    description: `
      <p>Developed as the capstone certification project for the Junior Web Programmer qualification under the Indonesian National Board for Professional Certification (BNSP). ACMS is designed to facilitate and organize academic consultation sessions between university lecturers and students.</p>
      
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
      </div>
    `
  },
  'katalog-inovasi': {
    meta: 'Innovation & Research Catalog | Politeknik Negeri Sriwijaya (2025)',
    title: 'Innovation & Research Catalog',
    tags: ['PHP', 'MySQL', 'JavaScript', 'HTML', 'CSS'],
    photos: [
      { src: 'assets/images/projects/katalog-inovasi/Landing Page Katalog Inovasi Mahasiswa.png', label: 'Hero Carousel & Featured Student Research Showcase' },
      { src: 'assets/images/projects/katalog-inovasi/Daftar Kategori Karya Inovasi.png', label: 'Field Categories Browsing (IT, Engineering, Renewable Energy)' },
      { src: 'assets/images/projects/katalog-inovasi/Detail Informasi.png', label: 'Detailed Research Page with Photo Gallery & Related Works' },
      { src: 'assets/images/projects/katalog-inovasi/Form Ide Inovasi.png', label: 'Catalog Submission Entry & Multi-Photo Upload Form' },
      { src: 'assets/images/projects/katalog-inovasi/Fitur Kelola Data.png', label: 'Dashboard to Add, Edit, and Delete Catalog Entries' },
      { src: 'assets/images/projects/katalog-inovasi/Login & Sign Up.png', label: 'Secure Login & Registration System with CSRF Protection' }
    ],
    description: `
      <div style="margin-bottom: 20px;">
        <h5 style="font-size: 15px; color: var(--red); margin-bottom: 8px; font-family: 'Plus Jakarta Sans', sans-serif; display: flex; align-items: center; gap: 7px;">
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
      </div>
    `
  },
  'hemat-laundry': {
    meta: 'Academic Project · Politeknik Negeri Sriwijaya (2025)',
    title: 'Hemat Laundry – Online Laundry Management System',
    tags: ['PHP', 'MySQL', 'HTML5', 'CSS3', 'JavaScript'],
    groups: [
      {
        id: 'admin',
        name: 'Admin Role',
        icon: 'fa-solid fa-user-shield',
        desc: 'Administrator dashboard with complete operational authority to configure service catalog pricing, create orders on behalf of customers, and oversee all system laundry orders.',
        photos: [
          { src: 'assets/images/projects/hemat-laundry/Dashboard Admin.png', label: 'Admin – Dashboard Overview' },
          { src: 'assets/images/projects/hemat-laundry/Create Order Admin.png', label: 'Admin – Create New Order' },
          { src: 'assets/images/projects/hemat-laundry/Order Management Admin.png', label: 'Admin – Order Management' },
          { src: 'assets/images/projects/hemat-laundry/Services Catalog.png', label: 'Admin – Services Catalog Management' }
        ]
      },
      {
        id: 'cashier',
        name: 'Cashier Role',
        icon: 'fa-solid fa-cash-register',
        desc: 'Cashier Point of Sale (POS) interface tailored for front-desk staff to input laundry orders, calculate automated billing weights, and manage daily customer transactions.',
        photos: [
          { src: 'assets/images/projects/hemat-laundry/Dashboard Cashier.png', label: 'Cashier – Dashboard Overview' },
          { src: 'assets/images/projects/hemat-laundry/Input Customer Order & Calculate Bill.png', label: 'Cashier – Input Order & Calculate Bill' },
          { src: 'assets/images/projects/hemat-laundry/Order Management Cashier.png', label: 'Cashier – Order Management' }
        ]
      },
      {
        id: 'customer',
        name: 'Customer Role',
        icon: 'fa-solid fa-user',
        desc: 'Customer portal designed for laundry clients to submit pickup/drop-off orders, select desired laundry packages, and track live order progress from wash to delivery.',
        photos: [
          { src: 'assets/images/projects/hemat-laundry/Dashboard Pelanggan.png', label: 'Customer – Dashboard Overview' },
          { src: 'assets/images/projects/hemat-laundry/Order Laundry.png', label: 'Customer – Place Laundry Order' },
          { src: 'assets/images/projects/hemat-laundry/Track Laundry Order.png', label: 'Customer – Track Laundry Order' }
        ]
      },
      {
        id: 'public',
        name: 'Public & Landing Pages',
        icon: 'fa-solid fa-globe',
        desc: 'Publicly accessible landing page showcasing promotional information, full price list catalog, real-time live cost calculator, and secure multi-role login portal.',
        photos: [
          { src: 'assets/images/projects/hemat-laundry/Landing Page.png', label: 'Landing Page – Public Homepage' },
          { src: 'assets/images/projects/hemat-laundry/Login User.png', label: 'User Login & Authentication' },
          { src: 'assets/images/projects/hemat-laundry/Pricelist & Catalog.png', label: 'Pricelist & Service Catalog' },
          { src: 'assets/images/projects/hemat-laundry/Live Cost Calculator.png', label: 'Live Cost Calculator' }
        ]
      }
    ],
    photos: [
      // General / Public Pages
      { src: 'assets/images/projects/hemat-laundry/Landing Page.png', label: '🌐 Landing Page – Public Homepage' },
      { src: 'assets/images/projects/hemat-laundry/Login User.png', label: '🌐 User Login & Authentication' },
      { src: 'assets/images/projects/hemat-laundry/Pricelist & Catalog.png', label: '🌐 Pricelist & Service Catalog' },
      { src: 'assets/images/projects/hemat-laundry/Live Cost Calculator.png', label: '🌐 Live Cost Calculator' },
      // Admin Role
      { src: 'assets/images/projects/hemat-laundry/Dashboard Admin.png', label: '👤 Admin – Dashboard Overview' },
      { src: 'assets/images/projects/hemat-laundry/Create Order Admin.png', label: '👤 Admin – Create New Order' },
      { src: 'assets/images/projects/hemat-laundry/Order Management Admin.png', label: '👤 Admin – Order Management' },
      { src: 'assets/images/projects/hemat-laundry/Services Catalog.png', label: '👤 Admin – Services Catalog Management' },
      // Cashier Role
      { src: 'assets/images/projects/hemat-laundry/Dashboard Cashier.png', label: '💼 Cashier – Dashboard Overview' },
      { src: 'assets/images/projects/hemat-laundry/Input Customer Order & Calculate Bill.png', label: '💼 Cashier – Input Order & Calculate Bill' },
      { src: 'assets/images/projects/hemat-laundry/Order Management Cashier.png', label: '💼 Cashier – Order Management' },
      // Customer Role
      { src: 'assets/images/projects/hemat-laundry/Dashboard Pelanggan.png', label: '🛒 Customer – Dashboard Overview' },
      { src: 'assets/images/projects/hemat-laundry/Order Laundry.png', label: '🛒 Customer – Place Laundry Order' },
      { src: 'assets/images/projects/hemat-laundry/Track Laundry Order.png', label: '🛒 Customer – Track Laundry Order' }
    ],
    description: `
      <div style="margin-bottom: 20px;">
        <h5 style="font-size: 15px; color: var(--red); margin-bottom: 8px; font-family: 'Plus Jakarta Sans', sans-serif; display: flex; align-items: center; gap: 7px;">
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
          <li><strong>Dashboard Overview:</strong> Cashier-specific summary panel showing today's pending orders, completed transactions, and queue status.</li>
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
      </div>
    `
  }
};

// =========================================================
// EXPERIENCE DATA & MODAL CONTENT
// =========================================================
const experienceData = {
  'pln': {
    meta: 'PLN Icon Plus · Palembang, Indonesia (July 2026 – December 2026)',
    title: 'Telecollection Intern & Technology Workflow Contributor',
    tags: ['Telecollection', 'Customer Data Management', 'iCRM', 'Process Improvement', 'B2B Sales Reimbursement', 'Web Development'],
    photos: [
      { src: 'assets/images/experience/pln/thesis-project.jpeg', label: '🎓 Thesis Project – B2B Sales Reimbursement Web App Presentation' },
      { src: 'assets/images/experience/pln/work-practice-project.jpeg', label: '💻 Work Practice Project – Website Solution & Prototype Demo with Mentor' },
      { src: 'assets/images/experience/pln/aktivitas-magang-1.jpeg', label: '👥 Internship Activity – B2B Marketing & Sales Event at PLN Icon Plus' },
      { src: 'assets/images/experience/pln/aktivitas-magang-2.jpeg', label: '🏢 Team Gathering – SBU Regional Sumbagsel Telecollection Team' },
      { src: 'assets/images/experience/pln/pln-intern-certificate.png', label: '📜 Official Certificate of Completion – PT PLN Icon Plus' }
    ],
    description: `
      <div style="margin-bottom: 20px;">
        <h5 style="font-size: 15px; color: var(--red); margin-bottom: 8px; font-family: 'Plus Jakarta Sans', sans-serif; display: flex; align-items: center; gap: 7px;">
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
      </div>
    `
  },
  'dinas': {
    meta: 'Dinas Tenaga Kerja dan Transmigrasi · Palembang, Indonesia (January 2022 – April 2022)',
    title: 'Administrative Assistant Intern',
    tags: ['Administration', 'Document Distribution', 'Record Archiving', 'Office Workflow', 'Public Sector'],
    photos: [
      { src: 'assets/images/experience/dinas/dinas-intern-certificate.png', label: '📜 Vocational Internship Certificate (PKL) – Grade: Excellent' }
    ],
    description: `
      <div style="margin-bottom: 20px;">
        <h5 style="font-size: 15px; color: var(--red); margin-bottom: 8px; font-family: 'Plus Jakarta Sans', sans-serif; display: flex; align-items: center; gap: 7px;">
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
      </div>
    `
  },
  'simpony': {
    meta: 'UKM SIMPONY · Politeknik Negeri Sriwijaya (2023 – 2024)',
    title: 'Staff of Public Relations',
    tags: ['Public Relations', 'Digital Content', 'Event Documentation', 'Poster Design', 'Choir Performance', 'Social Media'],
    photos: [
      { src: 'assets/images/experience/simpony/gebyar-simpony-1.jpeg', label: '📸 Public Relations Team – Gebyar SIMPONY Event Documentation' },
      { src: 'assets/images/experience/simpony/gebyar-simpony-2.jpeg', label: '🎉 Grand Stage Performance & All Committee Gathering – Gebyar SIMPONY' },
      { src: 'assets/images/experience/simpony/dokumentasi-humas.jpeg', label: '🤝 Public Relations (Humas) Division Coordination & Live Report Team' },
      { src: 'assets/images/experience/simpony/simponys-choir.jpeg', label: '🎵 SIMPONY Choir Vocalist – Polsri Graduation Ceremony & Cultural Attire' },
      { src: 'assets/images/experience/simpony/dokumentasi-latihan.jpeg', label: '🎼 Intensive Choir & Artistic Rehearsal Session at Polsri Hall' },
      { src: 'assets/images/experience/simpony/simpony-sertif.png', label: '📜 Official Certificate – Public Relations Committee Member Gebyar SIMPONY' }
    ],
    description: `
      <div style="margin-bottom: 20px;">
        <h5 style="font-size: 15px; color: var(--red); margin-bottom: 8px; font-family: 'Plus Jakarta Sans', sans-serif; display: flex; align-items: center; gap: 7px;">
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
      </div>
    `
  }
};

// Modal Elements
const projectModal = document.getElementById('projectModal');
const modalClose = document.getElementById('modalClose');
const modalBackdrop = document.getElementById('modalBackdrop');
const modalMeta = document.getElementById('modalMeta');
const modalTitle = document.getElementById('modalTitle');
const modalTags = document.getElementById('modalTags');
const modalRoleTabs = document.getElementById('modalRoleTabs');
const modalGallery = document.getElementById('modalGallery');
const modalPhotoCount = document.getElementById('modalPhotoCount');
const modalDescription = document.getElementById('modalDescription');

// Lightbox Elements
const lightboxModal = document.getElementById('lightboxModal');
const lightboxClose = document.getElementById('lightboxClose');
const lightboxImg = document.getElementById('lightboxImg');

function openProjectModal(projectId) {
  const data = projectsData[projectId];
  if (!data || !projectModal) return;

  modalMeta.textContent = data.meta;
  modalTitle.textContent = data.title;
  modalTags.innerHTML = data.tags.map(tag => `<span>${tag}</span>`).join('');
  modalPhotoCount.textContent = data.photos.length;
  modalDescription.innerHTML = data.description;

  if (data.groups && modalRoleTabs) {
    modalRoleTabs.style.display = 'flex';
    modalRoleTabs.innerHTML = `
      <button type="button" class="role-tab-btn active" data-role="all">
        <i class="fa-solid fa-layer-group"></i> All Screenshots <span class="role-count">${data.photos.length}</span>
      </button>
      ${data.groups.map(group => `
        <button type="button" class="role-tab-btn" data-role="${group.id}">
          <i class="${group.icon}"></i> ${group.name} <span class="role-count">${group.photos.length}</span>
        </button>
      `).join('')}
    `;

    modalGallery.className = 'role-group-container';
    modalGallery.innerHTML = data.groups.map(group => `
      <div class="role-group-card" data-role-group="${group.id}">
        <div class="role-group-header">
          <div class="role-group-title">
            <i class="${group.icon}"></i>
            <span>${group.name}</span>
          </div>
          <span class="role-group-badge"><i class="fa-regular fa-image"></i> ${group.photos.length} Screenshots</span>
        </div>
        <p class="role-group-desc">${group.desc}</p>
        <div class="modal-gallery">
          ${group.photos.map(photo => `
            <div class="modal-gallery-item" data-src="${photo.src}" title="Click to zoom image">
              <img src="${photo.src}" alt="${photo.label}" loading="lazy">
              <div class="modal-gallery-caption">
                <i class="fa-regular fa-image"></i> ${photo.label}
              </div>
            </div>
          `).join('')}
        </div>
      </div>
    `).join('');

    const tabButtons = modalRoleTabs.querySelectorAll('.role-tab-btn');
    const groupCards = modalGallery.querySelectorAll('.role-group-card');
    tabButtons.forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        tabButtons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const role = btn.dataset.role;
        groupCards.forEach(card => {
          if (role === 'all' || card.dataset.roleGroup === role) {
            card.style.display = '';
          } else {
            card.style.display = 'none';
          }
        });
      });
    });

  } else {
    if (modalRoleTabs) {
      modalRoleTabs.style.display = 'none';
      modalRoleTabs.innerHTML = '';
    }
    modalGallery.className = 'modal-gallery';
    modalGallery.innerHTML = data.photos.map(photo => `
      <div class="modal-gallery-item" data-src="${photo.src}" title="Click to zoom image">
        <img src="${photo.src}" alt="${photo.label}" loading="lazy">
        <div class="modal-gallery-caption">
          <i class="fa-regular fa-image"></i> ${photo.label}
        </div>
      </div>
    `).join('');
  }

  // Pasang event click lightbox pada tiap foto galeri
  modalGallery.querySelectorAll('.modal-gallery-item').forEach(item => {
    item.addEventListener('click', (e) => {
      e.stopPropagation();
      lightboxImg.src = item.dataset.src;
      lightboxModal.classList.add('active');
    });
  });

  projectModal.classList.add('active');
  projectModal.setAttribute('aria-hidden', 'false');
  document.body.style.overflow = 'hidden';
}

function openExperienceModal(expId) {
  const data = experienceData[expId];
  if (!data || !projectModal) return;

  modalMeta.textContent = data.meta;
  modalTitle.textContent = data.title;
  modalTags.innerHTML = data.tags.map(tag => `<span>${tag}</span>`).join('');
  modalPhotoCount.textContent = data.photos.length;
  modalDescription.innerHTML = data.description;

  if (modalRoleTabs) {
    modalRoleTabs.style.display = 'none';
    modalRoleTabs.innerHTML = '';
  }

  modalGallery.className = 'modal-gallery';
  modalGallery.innerHTML = data.photos.map(photo => `
    <div class="modal-gallery-item" data-src="${photo.src}" title="Click to zoom image">
      <img src="${photo.src}" alt="${photo.label}" loading="lazy">
      <div class="modal-gallery-caption">
        <i class="fa-regular fa-image"></i> ${photo.label}
      </div>
    </div>
  `).join('');

  // Pasang event click lightbox pada tiap foto galeri
  modalGallery.querySelectorAll('.modal-gallery-item').forEach(item => {
    item.addEventListener('click', (e) => {
      e.stopPropagation();
      lightboxImg.src = item.dataset.src;
      lightboxModal.classList.add('active');
    });
  });

  projectModal.classList.add('active');
  projectModal.setAttribute('aria-hidden', 'false');
  document.body.style.overflow = 'hidden';
}

function closeProjectModal() {
  if (!projectModal) return;
  projectModal.classList.remove('active');
  projectModal.setAttribute('aria-hidden', 'true');
  document.body.style.overflow = '';
}

function closeLightbox() {
  if (!lightboxModal) return;
  lightboxModal.classList.remove('active');
}

// Event Listeners for Project Cards
document.querySelectorAll('.project-card').forEach(card => {
  card.addEventListener('click', () => {
    const projectId = card.dataset.projectId;
    if (projectId) {
      openProjectModal(projectId);
    }
  });
});

// Event Listeners for Certificate Preview in Lightbox
document.querySelectorAll('.certificate-image').forEach(item => {
  item.style.cursor = 'pointer';
  item.addEventListener('click', () => {
    const img = item.querySelector('img');
    if (img && lightboxModal && lightboxImg) {
      lightboxImg.src = img.src;
      lightboxModal.classList.add('active');
    }
  });
});

if (modalClose) modalClose.addEventListener('click', closeProjectModal);
if (modalBackdrop) modalBackdrop.addEventListener('click', closeProjectModal);
if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
if (lightboxModal) {
  lightboxModal.addEventListener('click', (e) => {
    if (e.target === lightboxModal) closeLightbox();
  });
}

window.openProjectModal = openProjectModal;
window.openExperienceModal = openExperienceModal;
window.closeProjectModal = closeProjectModal;
window.closeLightbox = closeLightbox;

// Close modal with Escape key
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') {
    if (lightboxModal && lightboxModal.classList.contains('active')) {
      closeLightbox();
    } else if (projectModal && projectModal.classList.contains('active')) {
      closeProjectModal();
    }
  }
});
