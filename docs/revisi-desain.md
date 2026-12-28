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
