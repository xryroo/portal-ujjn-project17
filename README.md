# Portal Institusi Universitas Jarak Jauh Nusantara — Project 17

Portal web resmi **Universitas Jarak Jauh Nusantara** yang dirancang responsif untuk perangkat mobile (`360 px`) maupun desktop (`1366 px`), dilengkapi modul khusus **Pusat Bantuan: FAQ Berkategori** berbasis database dengan Panel Admin CRUD terautentikasi.

## Identitas Proyek

- **Institusi:** Universitas Jarak Jauh Nusantara
- **Nama Mahasiswa:** Muhammad Suryanata
- **NIM:** C030325088
- **Nomor Project:** 17 — Universitas Jarak Jauh
- **Modul Khusus Wajib:** Pusat Bantuan — FAQ Berkategori (`faq_categories` & `faqs`)
- **Website Live:** https://portal-ujjn-project17.vercel.app
- **Repositori GitHub:** https://github.com/xryroo/portal-ujjn-project17

---

## Fitur Utama

### Halaman Publik (`/`)
1. **Navbar Fixed-Top & Scroll-Spy:** Navigasi responsif dengan penyorotan menu aktif otomatis saat halaman digulir, drawer mobile interaktif, serta modal informasi pendaftaran mahasiswa baru.
2. **Hero Section & Statistik Institusi:** Headline keunggulan kuliah daring, 2 tombol CTA, foto editorial, serta 3 kartu statistik (*15.000+ Mahasiswa Aktif*, *12 Program Studi Terakreditasi*, *100% Fleksibel Daring*).
3. **Sambutan Rektor:** Profil pimpinan, kutipan komitmen pendidikan jarak jauh, dan foto editorial.
4. **Visi & Misi Institusi:** Kartu Visi bernuansa Marun dan daftar Misi terstruktur.
5. **Program Studi Unggulan:** 6 program studi lintas jenjang **Diploma (D3)**, **Sarjana (S1)**, dan **Magister (S2)** lengkap dengan status akreditasi.
6. **Fasilitas Pembelajaran Daring:** 4 fasilitas inti (*LMS Interaktif 24/7*, *Perpustakaan Digital*, *Tutorial Online*, dan *Layanan Konseling Akademik*).
7. **Berita & Pengumuman Terbaru:** Berita utama + berita tambahan dan panel pengumuman akademik dengan modal tampilan detail.
8. **Modul Khusus — Pusat Bantuan & FAQ Berkategori:**
   - Data kategori dan pertanyaan diambil langsung dari database PostgreSQL (`faq_categories` & `faqs`) melalui Laravel ke Alpine.js.
   - Pencarian real-time berdasarkan kata kunci pertanyaan, jawaban, atau kategori.
   - Filter kategori dinamis (`Semua`, `Pendaftaran`, `Pembayaran UKT`, `Perkuliahan & LMS`, `Ujian Daring`) lengkap dengan badge jumlah pertanyaan.
   - Accordion interaktif dengan kotak jawaban berlatar lembut (`#FDF7F8`) dan garis aksen marun di sisi kiri, state kosong ramah, serta CTA Layanan Bantuan.
9. **Footer 4 Kolom:** Profil singkat institusi, navigasi cepat, tautan filter FAQ langsung, kontak resmi, hak cipta, dan tautan **Login Admin** (`/login`).

### Panel Admin CRUD (`/login` & `/admin`)
- **Autentikasi Admin:** Halaman login bersih di `/login` dan logout aman (`POST /logout`) menggunakan session & middleware `auth`.
- **CRUD Kategori FAQ (`/admin/faq-categories`):** Tambah, lihat, edit, atur urutan tampil, aktif/nonaktif kategori, dan hapus kategori.
- **CRUD Pertanyaan FAQ (`/admin/faqs`):** Tambah, lihat, filter & cari, edit, atur status terbit/draf, atur urutan tampil, dan hapus pertanyaan FAQ. Setiap perubahan langsung tampil pada halaman publik `/`.

---

## Tech Stack

- **Backend:** Laravel 13 (PHP 8.3+)
- **Templating & Styling:** Blade, Tailwind CSS (tema Marun & Gading: `#6B1D2F`, `#C9973E`, `#FAF7F2`)
- **Interaktivitas Frontend:** Alpine.js v3 lokal (`public/assets/js/alpine.min.js`)
- **Database Produksi:** PostgreSQL (Supabase)
- **Deployment Serverless:** Vercel (`vercel-php@0.9.0`)
- **Pengujian Otomatis:** PHPUnit (Feature Tests)

---

## Akun Demo Admin

Untuk menguji fitur Panel Admin CRUD FAQ pada halaman `/login`:

- **URL Login:** `https://portal-ujjn-project17.vercel.app/login` (atau `/login` di lokal)
- **Email:** `admin@ujjn.ac.id`
- **Password:** `password123`

---

## Struktur Folder Utama

```text
├── api/index.php                       # Entrypoint serverless Vercel PHP
├── app/
│   ├── Http/Controllers/
│   │   ├── PortalController.php        # Controller halaman publik (/)
│   │   ├── AuthController.php          # Login & logout admin
│   │   └── Admin/
│   │       ├── FaqCategoryController.php
│   │       └── FaqController.php
│   ├── Models/
│   │   ├── FaqCategory.php
│   │   └── Faq.php
│   └── Providers/AppServiceProvider.php
├── database/
│   ├── migrations/                     # Migrasi faq_categories & faqs
│   └── seeders/DatabaseSeeder.php      # Seeder idempoten admin + 4 kategori + 12 FAQ
├── design/                             # Hasil ekspor Google Stitch MCP (DESIGN.md, screens, components)
├── docs/                               # PRD, prompt desain/frontend/backend, revisi desain, & screenshots
├── public/assets/                      # Aset gambar editorial & alpine.min.js lokal
├── resources/views/
│   ├── home.blade.php                  # Halaman publik utama
│   ├── auth/login.blade.php            # Halaman login admin
│   └── admin/                          # Layout & view CRUD Kategori FAQ + Pertanyaan FAQ
├── routes/web.php                      # Routing publik, auth, dan admin
├── tests/Feature/PortalFaqCrudTest.php # Pengujian fitur PHPUnit
└── vercel.json                         # Konfigurasi runtime & routing Vercel
```

---

## Menjalankan Proyek Secara Lokal

```bash
# 1. Instal dependensi PHP
composer install

# 2. Salin konfigurasi lingkungan dan generate APP_KEY
cp .env.example .env
php artisan key:generate

# 3. Jalankan migrasi dan seeder (aman dijalankan berulang)
php artisan migrate --seed

# 4. Jalankan server lokal
php artisan serve

# 5. Jalankan pengujian PHPUnit
php artisan test
```
