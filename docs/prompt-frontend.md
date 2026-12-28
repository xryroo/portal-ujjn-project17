# Prompt Frontend — Portal Universitas Jarak Jauh Nusantara (UJJN)

## Referensi Wajib

Baca terlebih dahulu:

- `docs/PRD.md` (fitur publik, modul khusus FAQ berkategori, entitas `faq_categories` & `faqs`, dan kriteria selesai)
- `AGENTS.md` (aturan teknis dan responsivitas)
- Seluruh file desain hasil ekspor di folder `design/` (`design/DESIGN.md`, `design/tokens.json`, `design/screens/beranda-desktop-1366px.html`, `design/screens/beranda-mobile-360px.html`, dan `design/components/`)

## Tugas

Bangun halaman publik utama portal **Universitas Jarak Jauh Nusantara (UJJN)** pada file **`index.html`** di root folder proyek agar siap langsung dibuka di browser dan di-deploy ke Vercel tanpa build step yang rumit.

## Ketentuan Teknis

1. **Stack:** HTML5 semantik, **Tailwind CSS** (CDN), **Alpine.js** (CDN), dan Google Fonts (`Plus Jakarta Sans` / `Inter`).
2. **Kesetiaan Desain:** Ikuti palet warna (`#1E3A8A` primer, `#0284C7` aksen, `#F8FAFC` latar, `#0F172A` teks) dan tata letak dari folder `design/`.
3. **Responsivitas Wajib:** Rapi tanpa horizontal scroll pada viewport **360 px (mobile)** dan **1366 px (desktop)**.
4. **Semua 8 Bagian Dasar Portal Wajib Ada:**
   - Navbar sticky (dengan menu hamburger interaktif di mobile menggunakan Alpine.js dan tautan navigasi smooth-scroll)
   - Hero section (headline, subjudul, 2 tombol CTA, ilustrasi/gambar responsif, dan 3 kartu statistik)
   - Sambutan Rektor (2 kolom desktop, 1 kolom mobile)
   - Visi & Misi (kartu Visi dan daftar Misi)
   - Program Studi (minimal 4–6 prodi dengan badge jenjang D3/S1/S2)
   - Fasilitas Pembelajaran Daring (4 kartu: LMS 24/7, Perpustakaan Digital, Tutorial Online, Layanan Konseling Akademik)
   - Berita & Pengumuman Terbaru (layout 2 kolom di desktop, bertumpuk rapi di mobile)
   - Footer 4 kolom (profil singkat, navigasi, tautan Pusat Bantuan, kontak resmi, copyright)
5. **Modul Khusus — Pusat Bantuan: FAQ Berkategori (Wajib Interaktif dengan Alpine.js):**
   - Struktur data JavaScript di dalam Alpine.js mengikuti entitas `faq_categories` (id, name, slug) dan `faqs` (id, faq_category_id, question, answer).
   - Minimal 4 kategori (`Pendaftaran`, `Pembayaran UKT`, `Perkuliahan & LMS`, `Ujian Daring`) + tombol `Semua`, masing-masing menampilkan **badge jumlah pertanyaan** secara dinamis.
   - Kolom pencarian real-time untuk memfilter pertanyaan berdasarkan kata kunci.
   - Daftar pertanyaan berbentuk **accordion** (klik untuk buka/tutup, dengan 1 pertanyaan terbuka secara default dan kotak jawaban berlatar `#EFF6FF` + garis aksen biru di kiri).
   - Pesan ramah jika hasil pencarian kosong + kartu CTA "Masih butuh bantuan? Hubungi Helpdesk UJJN" di bawah daftar FAQ.
6. **Konten:** Seluruh teks menggunakan Bahasa Indonesia yang natural dan realistis (tanpa Lorem Ipsum), tidak ada gambar rusak (gunakan gambar/SVG bersih), dan tidak ada API key atau rahasia apa pun.

## Riwayat Prompt Perbaikan (Perbaikan Kesalahan Agen)

### Perbaikan 1 — Aktivasi Modal, Indikator Navbar & Bug Rendering Alpine.js

- **Masalah Ditemukan:** Saat diuji di browser Edge, kartu Program Studi, Fasilitas, kategori FAQ, dan daftar pertanyaan FAQ kosong; tombol "Daftar Sekarang" & "Baca Selengkapnya" belum memunculkan aksi; serta menu aktif Navbar tertinggal di Beranda.
- **Tindakan & Prompt:** Meminta agen memperbaiki loop `x-for` Alpine.js, menambahkan modal pop-up pendaftaran calon mahasiswa baru, modal detail berita, tombol Helpdesk, serta memperbaiki breakpoint menu Navbar agar tampil di 1366 px.

### Perbaikan 2 — Solusi Blokir CDN Alpine.js di Edge & Overflow Mobile 360 px

- **Masalah Ditemukan:** Dari DevTools Console ditemukan error `net::ERR_BLOCKED_BY_RESPONSE.NotSameOrigin` karena Edge Tracking Prevention memblokir CDN `jsdelivr.net` untuk Alpine.js, serta ditemukan _horizontal overflow_ (elemen terpotong ke kanan) pada lebar 360 px.
- **Tindakan & Prompt:** Meminta agen mengunduh Alpine.js v3 secara lokal ke `assets/js/alpine.min.js` lalu memuatnya lewat `<script defer src="./assets/js/alpine.min.js"></script>`, serta merapikan kontainer mobile (`px-4`, `max-w-full`, `min-w-0`) agar pas di 360 px.

### Perbaikan 3 — Navbar Fixed saat Scroll, Hapus Class Aktif Ganda & Scroll-Spy

- **Masalah Ditemukan:** Penggunaan `overflow-x-hidden` mematikan `position: sticky` sehingga Navbar ikut tergulung ke atas; link Beranda masih menyimpan class aktif statis sehingga 2 menu aktif bersamaan; dan indikator Navbar belum otomatis mengikuti posisi scroll.
- **Tindakan & Prompt:** Meminta agen mengganti `overflow-x-hidden` ke `overflow-x: clip`, mengubah `<header>` menjadi `fixed top-0 inset-x-0 z-50` dengan `pt-16 lg:pt-20` pada `<main>`, menghapus class aktif statis pada Beranda agar sepenuhnya dikontrol `:class` Alpine.js, serta menambahkan method `init()` scroll-spy pada `ujjnPortal()`.
