# 🏡 KPR Rumahku - Aplikasi Cicilan Rumah

Aplikasi web KPR (Kredit Pemilikan Rumah) modern berbasis Laravel 11 dengan fitur lengkap.

## ✨ Fitur Utama

- **Landing Page** - Hero section, simulasi cepat, fitur, testimoni, FAQ, CTA
- **Simulasi KPR** - Kalkulasi realtime + Chart.js + jadwal angsuran tahunan
- **Pengajuan KPR** - Form lengkap dengan upload dokumen (KTP & Slip Gaji)
- **Dashboard User** - Pantau status pengajuan, riwayat simulasi
- **Admin Panel** - Statistik, approval pengajuan, manajemen user
- **Export PDF** - Download dokumen pengajuan sebagai PDF
- **Dark Mode** - Toggle dark/light mode
- **Authentication** - Login, Register, Profile, Ganti Password

## 🛠 Teknologi

| Teknologi | Versi |
|-----------|-------|
| Laravel | 11.x |
| PHP | ^8.2 |
| Tailwind CSS | via CDN |
| Chart.js | 4.4.x |
| SweetAlert2 | 11.x |
| DomPDF | 2.x |
| MySQL | 8.x |

## 🚀 Instalasi

```bash
# 1. Clone / download project
cd kpr-rumahku

# 2. Install PHP dependencies
composer install

# 3. Copy environment file
cp .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Konfigurasi database di .env
DB_DATABASE=kpr_rumahku
DB_USERNAME=root
DB_PASSWORD=

# 6. Buat database
mysql -u root -e "CREATE DATABASE kpr_rumahku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 7. Jalankan migrasi + seeder
php artisan migrate --seed

# 8. Buat symbolic link storage
php artisan storage:link

# 9. Jalankan server
php artisan serve
```

Akses: **http://localhost:8000**

## 🔑 Akun Default

| Role | Email | Password |
|------|-------|----------|
| **Admin** | admin@rumahku.id | admin123 |
| **User** | user@rumahku.id | user123 |

## 📁 Struktur Penting

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          ← Controller Admin
│   │   ├── Auth/           ← Login & Register
│   │   ├── LandingController.php
│   │   ├── SimulasiController.php
│   │   ├── PengajuanController.php
│   │   ├── ProfileController.php
│   │   └── DashboardController.php
│   ├── Middleware/
│   │   └── AdminMiddleware.php
│   └── Requests/           ← Form Validation
├── Models/
│   ├── User.php
│   ├── PengajuanKpr.php
│   └── SimulasiKpr.php
database/
├── migrations/             ← Skema database
└── seeders/                ← Data demo
resources/views/
├── layouts/                ← app, admin, guest
├── components/             ← Reusable Blade
├── landing/
├── simulasi/
├── pengajuan/
├── admin/
├── auth/
├── profile/
└── dashboard.blade.php
routes/
└── web.php                 ← Semua route
```

## 📸 Halaman Tersedia

| URL | Deskripsi |
|-----|-----------|
| `/` | Landing Page |
| `/simulasi` | Simulasi KPR |
| `/login` | Halaman Login |
| `/register` | Halaman Registrasi |
| `/dashboard` | Dashboard User |
| `/pengajuan/buat` | Form Pengajuan |
| `/pengajuan` | Daftar Pengajuan |
| `/admin` | Admin Dashboard |
| `/admin/pengajuan` | Admin: Data Pengajuan |
| `/admin/users` | Admin: Manajemen User |
