# Syakira Modesty Ratu Anggun — Personal Portfolio Website (Laravel)

Web portfolio profesional untuk **Syakira Modesty Ratu Anggun** (Lulusan Manajemen Informatika, Politeknik Negeri Sriwijaya), dibangun menggunakan **PHP Laravel Framework**, Tailwind/Custom CSS, dan Vanilla JavaScript. Siap di-deploy ke **Vercel** dan di-push ke **GitHub**.

---

## 🚀 Fitur & Struktur Proyek

- **Framework**: Laravel 11 / 13 (Blade Template, MVC Architecture)
- **Controller**: `app/Http/Controllers/PortfolioController.php`
- **View / Blade**: `resources/views/portfolio.blade.php`
- **Asset Statis**: `public/style.css`, `public/script.js`, `public/assets/`
- **Deploy Ready**: Siap deploy langsung ke **Vercel Serverless** melalui konfigurasi `vercel.json` dan `api/index.php`

---

## 💻 Menjalankan di Lokal (Local Development)

1. Pastikan PHP (>= 8.2) dan Composer sudah terpasang.
2. Buka terminal di folder proyek ini:
   ```bash
   php artisan serve --port=8000
   ```
3. Buka browser di:
   ```
   http://localhost:8000
   ```

---

## 📦 Panduan Upload ke GitHub

Jika belum ada Git di komputer Anda, silakan unduh dan pasang [Git for Windows](https://git-scm.com/download/win) terlebih dahulu.

1. Buka terminal (PowerShell / Command Prompt / Git Bash) di folder proyek ini:
   ```bash
   cd c:\Users\Tegar\Downloads\portfolio_template
   ```

2. Inisialisasi Git repository & commit:
   ```bash
   git init
   git add .
   git commit -m "Initial commit: Syakira Modesty Portfolio with Laravel & Vercel ready"
   ```

3. Buat repository baru di [GitHub](https://github.com/new) (misalnya: `portfolio-syakira`).

4. Hubungkan remote GitHub dan push:
   ```bash
   git branch -M main
   git remote add origin https://github.com/USERNAME_KAMU/portfolio-syakira.git
   git push -u origin main
   ```

*(Catatan: File `.env` dan folder `vendor/` otomatis diabaikan oleh `.gitignore` sehingga repository tetap bersih dan aman).*

---

## ⚡ Panduan Hosting di Vercel

Proyek ini sudah dilengkapi dengan:
- `vercel.json` (konfigurasi routing serverless PHP runtime `@vercel/php`)
- `api/index.php` (entrypoint serverless yang otomatis menangani writable `/tmp/storage` di Vercel)
- `bootstrap/app.php` (otomatis mendeteksi environment Vercel)

### Langkah-langkah Deploy:
1. Masuk ke [Vercel](https://vercel.com/) dan klik **"Add New..." > "Project"**.
2. Pilih repository GitHub Anda (`portfolio-syakira`) lalu klik **Import**.
3. Pada halaman konfigurasi project:
   - **Framework Preset**: Biarkan **Other** (karena Vercel membaca `vercel.json`).
   - **Root Directory**: `./` (default).
   - Di bagian **Environment Variables**, tambahkan satu variabel penting:
     - **Key**: `APP_KEY`
     - **Value**: Masukkan nilai `APP_KEY` dari file `.env` lokal Anda (contoh: `base64:...`).
4. Klik **Deploy**!
5. Tunggu sekitar 1–2 menit, website portfolio Anda sudah aktif secara global dengan domain gratis `https://nama-proyek.vercel.app`!

---

## 📄 Lisensi
Dibuat untuk portofolio pribadi Syakira Modesty Ratu Anggun.
