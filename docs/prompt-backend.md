# Prompt Backend & Deployment — Universitas Jarak Jauh Nusantara (Project 17)

Dokumen ini merangkum rangkaian prompt dan langkah implementasi backend **Laravel 13**, integrasi database **PostgreSQL Supabase**, deployment serverless ke **Vercel (`vercel-php@0.9.0`)**, penanganan kendala teknis yang ditemukan selama deployment, serta revisi tema visual akhir.

> **Catatan Keamanan:** Seluruh nilai rahasia (`APP_KEY`, `DB_PASSWORD`, API key, maupun isi file `.env`) sengaja tidak dicantumkan pada dokumen ini maupun kode repositori.

---

## 1. Upgrade Laravel 13 Full-Stack & Modul Khusus CRUD FAQ

### Ringkasan Prompt

Mengubah purwarupa statis `index.html` menjadi aplikasi full-stack Laravel 13 berdasarkan `docs/PRD.md` dengan cakupan:

1. **Aset Lokal (`public/assets/`):** Menyalin `assets/images/*` dan `assets/js/alpine.min.js` ke `public/assets/` agar dapat dipanggil melalui helper `asset()` di Blade tanpa kendala pemblokiran CDN (Tracking Prevention / `NotSameOrigin`).
2. **Migrasi & Model (Kompatibel MySQL & PostgreSQL):**
   - `faq_categories` (`id`, `name`, `slug` unik, `description` nullable, `sort_order`, `is_active`, timestamps) + model `App\Models\FaqCategory` (`hasMany` ke `Faq`).
   - `faqs` (`id`, `faq_category_id` foreign key `cascadeOnDelete`, `question`, `answer`, `sort_order`, `is_published`, timestamps) + model `App\Models\Faq` (`belongsTo` ke `FaqCategory`).
3. **Seeder Idempoten (`DatabaseSeeder`):**
   - Membuat 1 akun admin default menggunakan `updateOrCreate` agar aman dijalankan berulang kali.
   - Mengisi 4 kategori FAQ (*Pendaftaran*, *Pembayaran UKT*, *Perkuliahan & LMS*, *Ujian Daring*) dan 12 pertanyaan FAQ realistis seputar kuliah jarak jauh menggunakan `updateOrCreate`.
4. **Halaman Publik Blade (`GET /` → `PortalController@index` → `resources/views/home.blade.php`):**
   - Mempertahankan 8 bagian dasar portal, responsivitas `360px` & `1366px`, navbar fixed-top + scroll-spy, modal Pendaftaran, dan modal Berita/Pengumuman.
   - Mengambil kategori aktif dan FAQ terbit langsung dari database lalu meneruskannya ke Alpine.js menggunakan `@js(...)` sehingga setiap perubahan di Panel Admin langsung tercermin di halaman publik.
   - Menambahkan tautan **Login Admin** (`/login`) pada footer.
5. **Autentikasi & Panel CRUD Admin (Middleware `auth`):**
   - Rute `GET/POST /login` dan `POST /logout` (`AuthController`).
   - Panel Admin di `/admin` (redirect ke `/admin/faqs`) dengan CRUD penuh (Tambah, Lihat, Edit, Hapus + validasi + notifikasi flash) untuk **Kategori FAQ** (`/admin/faq-categories`) dan **Pertanyaan FAQ** (`/admin/faqs`), lengkap dengan tombol kembali ke Halaman Publik dan Logout.
6. **Pengujian Otomatis (PHPUnit):**
   - Feature test di `tests/Feature/PortalFaqCrudTest.php` memverifikasi idempotensi seeder, proteksi middleware `auth`, login/logout admin, CRUD kategori & pertanyaan FAQ, serta sinkronisasi langsung ke halaman publik `/`.

---

## 2. Konfigurasi Deployment Vercel + PostgreSQL Supabase

### Ringkasan Prompt

Menyiapkan aplikasi Laravel 13 agar berjalan pada arsitektur serverless Vercel dengan database PostgreSQL Supabase:

1. **Entrypoint Serverless (`api/index.php`):** Meneruskan seluruh request ke `public/index.php`.
2. **Pengecualian Upload (`.vercelignore`):** Mengabaikan `/vendor`, `/node_modules`, dan `.env` saat build di Vercel.
3. **Konfigurasi `vercel.json` (version 2):**
   - Runtime PHP: `"api/index.php": { "runtime": "vercel-php@0.9.0" }`.
   - Routing statis & aplikasi: `/assets/(.*)` → `/public/assets/$1`, `/favicon.ico` → `/public/favicon.ico`, dan `/(.*)` → `/api/index.php`.
   - Variabel lingkungan non-rahasia (cache Laravel diarahkan ke `/tmp`, `SESSION_DRIVER=cookie`, `CACHE_STORE=array`, `LOG_CHANNEL=stderr`, `DB_CONNECTION=pgsql`, `DB_SSLMODE=require`).
   - Variabel rahasia (`APP_KEY`, `DB_PASSWORD`, dan `APP_URL`) diatur secara aman melalui menu **Settings → Environment Variables** di dashboard Vercel.
4. **Paksa Skema HTTPS (`app/Providers/AppServiceProvider.php`):** Menambahkan `URL::forceScheme('https')` di dalam `boot()` saat `app()->environment('production')` agar seluruh URL aset dan form di Vercel menggunakan HTTPS.

---

## 3. Catatan Perbaikan Kendala Teknis Deployment

Selama proses integrasi dan deployment ke Supabase & Vercel, terdapat dua kendala utama yang berhasil diidentifikasi dan diselesaikan:

1. **Kendala Driver PostgreSQL (`pdo_pgsql`):**
   - Saat menjalankan migrasi/seeding dari lokal ke database PostgreSQL Supabase, PHP memerlukan ekstensi `pdo_pgsql` dan `pgsql` aktif pada konfigurasi `php.ini` agar koneksi `DB_CONNECTION=pgsql` dengan `DB_SSLMODE=require` dapat tersambung ke Supabase Pooler (`port 5432`).
   - Setelah ekstensi `pdo_pgsql` diaktifkan dan kredensial Supabase dikonfigurasi di `.env` lokal serta Environment Variables Vercel, proses `php artisan migrate --force` dan `php artisan db:seed --force` berjalan lancar.
2. **Kendala Output Directory Vercel (`outputDirectory: "public"`):**
   - Pada konfigurasi build Vercel untuk proyek Laravel yang menggunakan `api/index.php` dan `routes` kustom, pengaturan `outputDirectory` perlu diselaraskan ke `"public"` (serta pemetaan rute `/assets/(.*)` yang tepat) agar aset statis gambar editorial dan `alpine.min.js` terlayani tanpa `404` di produksi.

---

## 4. Revisi Tema Visual Akhir (Marun & Gading + Nama Lengkap Institusi)

### Ringkasan Prompt

Melakukan penyegaran identitas visual pada seluruh tampilan Blade (`home.blade.php`, `auth/login.blade.php`, `admin/layouts/app.blade.php`, serta seluruh view CRUD di `admin/faqs/` dan `admin/faq-categories/`):

- Mengganti tema biru standar menjadi **Marun & Gading (Akademis & Prestisius)** (`#6B1D2F`, `#4F1322`, `#2B0C14`, aksen emas lembut `#C9973E`/`#D4A359`, latar putih gading `#FAF7F2` & `#F3ECE1`, serta jawaban FAQ `#FDF7F8` dengan garis aksen kiri marun) untuk menghindari kesan generik dan memperkuat karakter akademis.
- Mengganti seluruh singkatan "UJJN" pada judul `<title>`, logo/brand navbar, heading utama, footer, halaman login, dan Panel Admin menjadi nama lengkap **Universitas Jarak Jauh Nusantara** sambil menjaga responsivitas `360px` dan `1366px`.
- Mempertahankan seluruh fungsi backend, database Supabase, Alpine.js lokal, 3 foto editorial di `public/assets/images/`, serta konfigurasi deployment Vercel.
