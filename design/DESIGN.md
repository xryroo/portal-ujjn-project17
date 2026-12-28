---
name: "UJJN Academic System"
description: "Sistem desain akademik modern, bersih, dan terpercaya untuk Universitas Jarak Jauh Nusantara (UJJN)."
---

## Overview

Sistem desain **Universitas Jarak Jauh Nusantara (UJJN)** mengusung pendekatan **Corporate / Modern** dengan keterbacaan editorial yang jernih. Dirancang khusus untuk mahasiswa pendidikan jarak jauh dari berbagai daerah di Indonesia, antarmuka ini memprioritaskan hierarki informasi yang tegas, kontras tinggi yang nyaman dibaca dalam durasi lama, serta navigasi yang intuitif baik di layar desktop (1366 px) maupun perangkat seluler (360 px).

## Colors

Palet warna berpusat pada **Biru Tua Akademik (`#1E3A8A`)** sebagai simbol kredibilitas dan wibawa institusi pendidikan tinggi, dipadukan dengan **Biru Langit (`#0284C7`)** sebagai aksen interaktif yang segar dan modern. Latar belakang menggunakan putih keabuan sangat muda (`#F8FAFC`) dengan kartu putih bersih (`#FFFFFF`) serta teks gelap (`#0F172A`) untuk memastikan kenyamanan baca maksimal.

- **Primary (`#1E3A8A`):** Digunakan untuk tombol aksi utama (CTA), header merek, tautan aktif, dan penekanan struktural.
- **Accent (`#0284C7`):** Digunakan sebagai aksen visual untuk ikon, garis penanda, badge sorotan, dan indikator aktif.
- **Surface (`#F8FAFC`) & Surface Card (`#FFFFFF`):** Memisahkan latar halaman dari kontainer konten secara halus tanpa beban visual berlebih.

```yaml
colors:
  primary: "#1E3A8A"
  on-primary: "#FFFFFF"
  primary-dark: "#05297A"
  primary-container: "#EFF0FF"
  on-primary-container: "#00164E"
  accent: "#0284C7"
  accent-dark: "#006398"
  on-accent-dark: "#FFFFFF"
  accent-soft: "#E7F2FF"
  on-accent-soft: "#003351"
  surface: "#F8FAFC"
  on-surface: "#0F172A"
  surface-card: "#FFFFFF"
  on-surface-card: "#0F172A"
  surface-variant: "#EFF0FF"
  on-surface-variant: "#38485D"
  outline: "#68788F"
  outline-variant: "#E1E1EF"
  success: "#15803D"
  on-success: "#FFFFFF"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
```

## Typography

Tipografi menggunakan keluarga tunggal **Plus Jakarta Sans** untuk seluruh tingkatan teks (superfamily), memadukan ketegasan geometris pada judul besar dengan keterbacaan tinggi pada paragraf panjang berbahasa Indonesia. Setiap ukuran di atas 32px memiliki padanan `-mobile` untuk tampilan seluler.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 44px
    fontWeight: 800
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 30px
    fontWeight: 800
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 34px
    fontWeight: 700
    lineHeight: 42px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.15px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 34px
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
  title-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
  body-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
  body-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
  label-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
  label-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 14px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** (maksimal 1240px pada viewport desktop 1366px) dan **Fluid Single-Column Grid** pada viewport seluler (360px). Skala jarak berbasis kelipatan 8px (dengan langkah 4px untuk penyesuaian mikro) menjaga ritme vertikal dan horizontal yang konsisten.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section-sm: 48px
  section-lg: 72px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual dibangun melalui **Tonal Layers** dan **Low-Contrast Outlines** (`outline-variant` `#E1E1EF`). Kartu informasi menggunakan permukaan `#FFFFFF` di atas latar `#F8FAFC` dengan batas tipis 1px dan bayangan halus yang hanya muncul atau menguat pada elemen interaktif (tombol CTA, kartu program studi, dan panel FAQ aktif).

## Shapes

Sudut membulat memberi kesan ramah dan modern namun tetap terjaga ketegasannya untuk konteks institusi akademik. Kartu menggunakan `md` (12px) hingga `lg` (16px), tombol menggunakan `DEFAULT` (8px), dan filter kategori serta badge jenjang menggunakan `full` (pill).

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Animasi bersifat cepat, fungsional, dan tidak mengganggu fokus membaca. Perubahan status tombol dan tab berlangsung seketika, sementara buka-tutup accordion FAQ menggunakan transisi halus. Menghormati `prefers-reduced-motion`.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  accordion-toggle:
    duration: 200ms
    delay: 0ms
    timingFunction: ease-in-out
```

## Voice & Content Strategy

- **Nada Suara:** Formal-akademik yang hangat, inklusif, dan lugas. Menghindari jargon teknis berlebihan serta menggunakan kalimat aktif yang langsung membantu calon mahasiswa dan mahasiswa aktif.
- **Kapitalisasi:** *Title Case* untuk judul bagian utama, nama program studi, dan menu navigasi; *Sentence case* untuk subjudul, deskripsi, dan jawaban FAQ.
- **Label Aksi:** Menggunakan frasa kata kerja yang jelas tujuannya (contoh: *"Daftar Sekarang"*, *"Jelajahi Program Studi"*, *"Buka Pusat Bantuan"*).
- **Angka & Tanggal:** Format Indonesia standar (pemisah ribuan dengan titik seperti `15.000+`, tanggal `28 Desember 2026`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Accordion** → `@components/accordion.html` — `accordion-single`, `accordion-group`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Tabs** → `@components/tabs.html` — `tabs-horizontal`, `tabs-with-icon`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
