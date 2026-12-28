# Daftar Revisi Desain Google Stitch — Portal UJJN (Project 17)

- **Nama Proyek Stitch:** Portal UJJN Project 17
- **Layar yang Dihasilkan:** `UJJN — Design System`, `UJJN — Beranda (Desktop 1366px)`, dan `UJJN — Beranda (Mobile 360px)`

## Iterasi 0 — Desain Awal

- **Prompt:** Menggunakan `docs/prompt-desain.md` (bagian `Prompt Utama`).
- **Hasil:** Menghasilkan Design System (palet biru tua akademik `#1E3A8A`, biru langit `#0284C7`, tipografi modern) serta tata letak awal beranda versi Desktop (1366 px) dan Mobile (360 px).
- **Bukti SS:** `docs/screenshots/03-stitch-awal.png`

## Revisi 1 — Penguatan Modul Khusus (Pusat Bantuan: FAQ Berkategori)

- **Alasan Revisi:** Modul khusus FAQ Berkategori merupakan pembeda utama penilaian Project 17 sehingga perlu kontras kategori aktif yang lebih tegas, indikator jumlah pertanyaan per kategori, serta contoh tampilan jawaban terbuka.
- **Prompt yang Digunakan:**
  > Revisi 1 — Perkuat bagian Modul Khusus "Pusat Bantuan & FAQ Berkategori" pada layar Desktop (1366px) dan Mobile (360px):
  >
  > 1. Tambahkan badge jumlah pertanyaan di setiap tombol filter kategori (Semua, Pendaftaran, Pembayaran UKT, Perkuliahan & LMS, Ujian Daring) dan buat kategori yang sedang aktif berwarna biru tua (#1E3A8A) dengan teks putih agar kontrasnya lebih tegas.
  > 2. Buat kolom pencarian FAQ lebih menonjol dengan ikon kaca pembesar dan teks petunjuk singkat di bawahnya.
  > 3. Tampilkan 1 pertanyaan dalam kondisi terbuka (expanded) dengan kotak jawaban berlatar biru sangat muda (#EFF6FF) dan garis aksen biru di sisi kiri, serta tambahkan kartu CTA bantuan lanjutan ("Masih butuh bantuan? Hubungi Helpdesk UJJN") di bagian bawah section FAQ.
- **Perubahan yang Diterapkan:** Badge jumlah pertanyaan tampil di semua tab kategori, status aktif berkontras tinggi (`#1E3A8A`), kolom pencarian dilengkapi petunjuk singkat, satu item accordion terbuka dengan aksen biru muda, dan kartu CTA Helpdesk ditambahkan di bawah daftar FAQ.
- **Bukti SS:** `docs/screenshots/04-stitch-revisi-1.png`

## Revisi 2 — Ergonomi Mobile (360 px) & Hierarki Visual Desktop (1366 px)

- **Alasan Revisi:** Memastikan kenyamanan baca (_usability_) dan area sentuh (_tap target_) pada layar sempit 360 px serta memperjelas pemindaian informasi (badge jenjang prodi & tanggal pengumuman) pada layar desktop 1366 px.
- **Prompt yang Digunakan:**
  > Revisi 2 — Sempurnakan kenyamanan baca (usability) pada layar Mobile (360px) dan hierarki visual pada Desktop (1366px):
  >
  > 1. Pada tampilan Mobile (360px): pastikan padding kiri-kanan konsisten (16px), tombol filter kategori FAQ memiliki jarak yang lega dan mudah ditekan jari (tap target nyaman), serta navbar menampilkan ikon menu hamburger yang jelas tanpa teks menumpuk.
  > 2. Pada tampilan Desktop (1366px): tambahkan jarak antar-section yang lebih lega, perjelas badge jenjang pada kartu Program Studi (mis. S1, D3) dan badge tanggal pada Pengumuman agar mudah dipindai, serta beri indikator menu aktif pada navbar.
  > 3. Pastikan seluruh elemen dan teks pada kedua layar tetap dalam Bahasa Indonesia yang konsisten tanpa ada bagian yang terpotong di tepi layar.
- **Perubahan yang Diterapkan:** Padding horizontal mobile konsisten 16 px dengan area sentuh tombol kategori minimal 44 px, navbar mobile rapi dengan ikon hamburger, jarak antar-section desktop lebih lega, serta badge jenjang prodi dan tanggal pengumuman lebih tegas.
- **Bukti SS:** `docs/screenshots/05-stitch-revisi-2.png`

## Revisi 3 — Revisi Tema Visual Marun & Gading, Pembaruan 3 Foto Editorial, & Penulisan Nama Lengkap Institusi

- **Alasan Revisi:** Palet biru standar (`#1E3A8A` / `#0284C7`) pada iterasi awal dinilai masih terasa generik/pasaran untuk portal institusi pendidikan tinggi. Revisi ini dilakukan guna membangun identitas visual akademis yang lebih prestisius, hangat, dan berwibawa, menyelaraskan 3 foto editorial terbaru pada portal, serta menyeragamkan penulisan nama lengkap **Universitas Jarak Jauh Nusantara** tanpa bergantung pada singkatan pada judul dan label tampilan utama.
- **Perubahan yang Diterapkan:**
  1. **Palet Warna Marun & Gading (Akademis & Prestisius):**
     - Primary Marun `#6B1D2F` (hover/dark `#4F1322`, footer/header gelap `#2B0C14`)
     - Aksen Emas Lembut `#C9973E` / `#D4A359` (badge/highlight `#FBF5E8`, border aksen `#E8D5B0`)
     - Latar Putih Gading `#FAF7F2` (section selang-seling `#F3ECE1`, kartu `#FFFFFF` dengan border hangat `#E6DDD0`)
     - Teks utama `#1F181A` dan teks sekunder `#5C5154`
  2. **Penguatan Visual Modul Pusat Bantuan (FAQ Berkategori):** Tab kategori aktif menggunakan Marun `#6B1D2F` dengan teks putih, kotak jawaban accordion terbuka berlatar `#FDF7F8` dengan garis aksen marun di sisi kiri (`#6B1D2F`), serta badge kategori bernuansa emas lembut (`#FBF5E8` / `#E8D5B0`).
  3. **Pembaruan 3 Foto Editorial:** Mempertahankan dan menampilkan 3 foto lokal terbaru pada `public/assets/images/` (`hero-mahasiswa.jpg`, `rektor-ujjn.jpg`, `berita-seminar.jpg`) dengan bingkai border hangat yang serasi.
  4. **Penulisan Nama Lengkap Institusi:** Mengganti seluruh singkatan "UJJN" pada `<title>`, brand/logo navbar, heading utama, footer, halaman `/login`, dan Panel Admin menjadi **"Universitas Jarak Jauh Nusantara"** dengan pengaturan tipografi responsif agar tetap rapi dan tidak terpotong pada viewport 1366 px maupun 360 px.
  5. **Konsistensi End-to-End:** Menerapkan tema Marun & Gading yang sama secara konsisten di halaman publik (`/`), halaman login (`/login`), dan seluruh Panel Admin CRUD (`/admin/faqs` dan `/admin/faq-categories`).
