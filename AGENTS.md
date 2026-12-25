# AGENTS.md — Panduan Agen AI Project 17 (Portal UJJN)

## Konteks Proyek

- **Proyek:** Portal Institusi Universitas Jarak Jauh Nusantara (UJJN) — Project 17.
- **Modul Khusus Wajib:** Pusat Bantuan: FAQ Berkategori (entitas `faq_categories` dan `faqs`).
- **Sumber Kebenaran:** Selalu merujuk pada `docs/PRD.md` dan hasil ekspor desain di folder `design/`.

## Aturan Teknis

1. **Responsivitas Wajib:** Layout harus rapi tanpa horizontal scroll pada viewport **360 px** (mobile) dan **1366 px** (desktop).
2. **Styling & Interaktivitas:** Gunakan Tailwind CSS dengan kelas utilitas yang bersih dan Alpine.js untuk komponen interaktif (menu mobile, filter kategori FAQ, pencarian FAQ, accordion).
3. **Bahasa Konten:** Gunakan Bahasa Indonesia formal yang ramah dan realistis (dilarang memakai Lorem Ipsum).
4. **Keamanan:** Dilarang menulis API key, password, atau isi `.env` ke dalam kode atau commit Git.
5. **Konvensi Folder:**
   - Dokumentasi & seluruh bukti prompt: `docs/`
   - Tangkapan layar bukti: `docs/screenshots/`
   - Hasil ekspor desain dari Stitch MCP: `design/`

## Checklist Verifikasi

- Seluruh 8 bagian dasar portal lengkap (hero, sambutan, berita, pengumuman, visi-misi, program studi, fasilitas, footer).
- Modul FAQ Berkategori memiliki minimal 4 kategori dan 8–12 pertanyaan seputar kuliah jarak jauh, lengkap dengan pencarian, filter kategori, dan accordion.
