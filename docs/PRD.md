# Product Requirements Document (PRD)

## Portal Institusi Universitas Jarak Jauh Nusantara (UJJN)

- **Nama Mahasiswa:** Muhammad Suryanata
- **NIM:** C030325088
- **Nomor Project:** 17 (Universitas Jarak Jauh)
- **Modul Khusus:** Pusat Bantuan — FAQ Berkategori

## 1. Tujuan Produk

Membangun portal web resmi Universitas Jarak Jauh Nusantara (UJJN) yang informatif, responsif di perangkat mobile maupun desktop, serta menyediakan modul khusus **Pusat Bantuan (FAQ Berkategori)** agar calon mahasiswa dan mahasiswa aktif dapat mencari informasi perkuliahan jarak jauh secara mandiri.

## 2. Fitur Publik (Dapat Diakses Tanpa Login)

1. **Hero Section:** Headline utama keunggulan kuliah jarak jauh, subjudul singkat, 2 tombol CTA (Daftar Mahasiswa Baru & Pusat Bantuan/FAQ), dan ringkasan statistik kampus.
2. **Sambutan Rektor:** Foto pimpinan, kutipan sambutan, dan komitmen pendidikan jarak jauh.
3. **Berita Kampus:** Daftar berita terbaru (judul, tanggal, kategori, ringkasan) beserta tampilan detail.
4. **Pengumuman:** Informasi akademik penting (jadwal registrasi, tutorial online, ujian daring).
5. **Visi & Misi:** Pernyataan visi institusi dan poin-poin misi terstruktur.
6. **Program Studi:** Daftar program studi jarak jauh (jenjang D3/S1/S2 dan deskripsi singkat).
7. **Fasilitas Pembelajaran Daring:** LMS 24/7, perpustakaan digital, tutorial online, dan layanan bimbingan akademik.
8. **Modul Khusus — Pusat Bantuan (FAQ Berkategori):**
    - Kolom pencarian pertanyaan secara langsung.
    - Tab/filter kategori FAQ (Semua, Pendaftaran, Pembayaran UKT, Perkuliahan & LMS, Ujian Daring).
    - Daftar pertanyaan berbentuk accordion (klik untuk buka/tutup jawaban).
    - Informasi kontak bantuan lanjutan jika jawaban belum ditemukan.
9. **Footer:** Profil singkat UJJN, tautan cepat, kontak resmi, alamat, dan hak cipta.

## 3. Fitur Admin (Akses Terbatas)

1. **Autentikasi Admin:** Login dan logout admin.
2. **Manajemen Konten Portal:** CRUD berita, pengumuman, program studi, dan fasilitas.
3. **CRUD Kategori FAQ (`faq_categories`):** Tambah, lihat, ubah, atur urutan, dan hapus kategori FAQ.
4. **CRUD Pertanyaan FAQ (`faqs`):** Tambah, lihat, ubah, atur status tampil, dan hapus pertanyaan FAQ yang terhubung ke kategori tertentu.

## 4. Hak Akses

| Peran                   | Hak Akses                                                                                                                          |
| :---------------------- | :--------------------------------------------------------------------------------------------------------------------------------- |
| **Publik / Pengunjung** | Mengakses seluruh halaman publik, mencari dan memfilter FAQ berdasarkan kategori, serta membaca berita dan pengumuman tanpa login. |
| **Admin Institusi**     | Seluruh akses publik ditambah login ke panel admin untuk melakukan CRUD konten portal, `faq_categories`, dan `faqs`.               |

## 5. Struktur Data Utama

### Tabel `faq_categories`

- `id` (PK, bigint)
- `name` (varchar, nama kategori FAQ)
- `slug` (varchar, unik)
- `description` (text, opsional)
- `sort_order` (integer, urutan tampil)
- `is_active` (boolean, default true)
- `created_at`, `updated_at` (timestamp)

### Tabel `faqs`

- `id` (PK, bigint)
- `faq_category_id` (FK -> `faq_categories.id`)
- `question` (varchar, teks pertanyaan)
- `answer` (text, teks jawaban)
- `sort_order` (integer)
- `is_published` (boolean, default true)
- `created_at`, `updated_at` (timestamp)

### Entitas Pendukung Portal

- `news` (`id`, `title`, `slug`, `excerpt`, `content`, `published_at`)
- `announcements` (`id`, `title`, `content`, `effective_date`)
- `study_programs` (`id`, `name`, `degree`, `description`)
- `facilities` (`id`, `name`, `description`, `icon`)

## 6. Syarat Teknis

- Tampilan rapi tanpa horizontal scroll pada lebar **360 px (mobile)** dan **1366 px (desktop)**.
- Stack: Tailwind CSS, Alpine.js, HTML/Blade, dan publikasi online tanpa login (Vercel).
- Tidak mengunggah `.env`, API key, atau password ke GitHub.

## 7. Kriteria Selesai (Definition of Done)

1. File `docs/PRD.md`, `AGENTS.md`, dan `docs/prompt-desain.md` tersedia di repositori.
2. Desain UI selesai dibuat di Google Stitch dengan minimal 2 kali revisi dan diekspor ke folder `design/` melalui MCP.
3. Seluruh fitur dasar portal dan modul khusus **Pusat Bantuan: FAQ Berkategori** tampil sesuai desain serta berfungsi interaktif di halaman publik.
4. Lolos uji tampilan responsif di lebar **360 px** dan **1366 px**.
5. Website aktif online tanpa login, seluruh bukti tersimpan di GitHub, laporan PDF selesai, dan video demo 5–8 menit diunggah ke YouTube.
