<!DOCTYPE html>
<html lang="id" class="scroll-smooth overflow-x-clip max-w-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Portal resmi Universitas Jarak Jauh Nusantara — Pendidikan tinggi daring terakreditasi dengan layanan Pusat Bantuan & FAQ Berkategori.">
  <title>Universitas Jarak Jauh Nusantara — Portal Pendidikan Tinggi Daring</title>

  <!-- Google Fonts: Plus Jakarta Sans & Material Symbols Outlined -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'primary': '#6B1D2F',
            'on-primary': '#FFFFFF',
            'primary-dark': '#4F1322',
            'primary-deep': '#2B0C14',
            'primary-container': '#F7ECEF',
            'on-primary-container': '#4F1322',
            'accent': '#C9973E',
            'accent-light': '#D4A359',
            'accent-dark': '#9C7125',
            'on-accent-dark': '#FFFFFF',
            'accent-soft': '#FBF5E8',
            'on-accent-soft': '#6E4E16',
            'accent-border': '#E8D5B0',
            'faq-answer': '#FDF7F8',
            'surface': '#FAF7F2',
            'surface-alt': '#F3ECE1',
            'on-surface': '#1F181A',
            'surface-card': '#FFFFFF',
            'on-surface-card': '#1F181A',
            'surface-variant': '#F3ECE1',
            'on-surface-variant': '#5C5154',
            'outline': '#8C7E81',
            'outline-variant': '#E6DDD0',
            'success': '#15803D',
            'on-success': '#FFFFFF',
            'warning': '#B45309',
            'on-warning': '#FFFFFF',
            'error': '#BA1A1A',
            'on-error': '#FFFFFF',
          },
          borderRadius: {
            'sm': '6px',
            'DEFAULT': '8px',
            'md': '12px',
            'lg': '16px',
            'xl': '24px',
            'full': '9999px',
          },
          spacing: {
            'gutter-xs': '4px',
            'gutter-sm': '8px',
            'gutter-md': '16px',
            'gutter-lg': '24px',
            'gutter-xl': '32px',
            'section-sm': '48px',
            'section-lg': '72px',
            'page-margin': '24px',
          },
          fontFamily: {
            'display': ['"Plus Jakarta Sans"', 'sans-serif'],
            'headline': ['"Plus Jakarta Sans"', 'sans-serif'],
            'title': ['"Plus Jakarta Sans"', 'sans-serif'],
            'body': ['"Plus Jakarta Sans"', 'sans-serif'],
            'label': ['"Plus Jakarta Sans"', 'sans-serif'],
          },
          fontSize: {
            'display-lg': ['44px', { lineHeight: '52px', letterSpacing: '-0.5px', fontWeight: '800' }],
            'display-lg-mobile': ['30px', { lineHeight: '38px', letterSpacing: '-0.25px', fontWeight: '800' }],
            'headline-lg': ['34px', { lineHeight: '42px', letterSpacing: '-0.25px', fontWeight: '700' }],
            'headline-lg-mobile': ['24px', { lineHeight: '32px', letterSpacing: '-0.15px', fontWeight: '700' }],
            'headline-md': ['26px', { lineHeight: '34px', fontWeight: '700' }],
            'headline-sm': ['20px', { lineHeight: '28px', fontWeight: '700' }],
            'title-lg': ['18px', { lineHeight: '26px', fontWeight: '600' }],
            'title-md': ['16px', { lineHeight: '24px', fontWeight: '600' }],
            'body-lg': ['16px', { lineHeight: '26px', fontWeight: '400' }],
            'body-md': ['14px', { lineHeight: '22px', fontWeight: '400' }],
            'label-lg': ['14px', { lineHeight: '20px', fontWeight: '600' }],
            'label-md': ['12px', { lineHeight: '16px', fontWeight: '600' }],
            'label-sm': ['12px', { lineHeight: '14px', fontWeight: '600' }],
          },
          transitionDuration: {
            'state-change': '150ms',
            'surface-enter': '250ms',
            'accordion-toggle': '200ms',
          },
          transitionTimingFunction: {
            'state-change': 'ease-out',
            'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
            'accordion-toggle': 'ease-in-out',
          },
        },
      },
    };
  </script>

  <!-- Definisi State & Data Alpine.js (FAQ diambil langsung dari database Laravel) -->
  <script>
    window.ujjnPortal = function () {
      var dbFaqCategories = @js($faqCategories);
      var dbFaqs = @js($faqs);

      return {
        mobileMenuOpen: false,
        activeNav: 'beranda',
        admissionModalOpen: false,
        detailModal: {
          open: false,
          badge: '',
          date: '',
          title: '',
          content: '',
        },

        study_programs: [
          {
            id: 1,
            name: 'D3 Manajemen Informatika',
            degree: 'D3',
            degree_label: 'Diploma (D3)',
            accreditation: 'Akreditasi Baik Sekali',
            duration: '6 Semester • Daring',
            icon: 'devices',
            description: 'Berfokus pada keterampilan praktis pengembangan aplikasi web, administrasi basis data, dan dukungan sistem TI perusahaan.',
          },
          {
            id: 2,
            name: 'S1 Teknik Informatika',
            degree: 'S1',
            degree_label: 'Sarjana (S1)',
            accreditation: 'Akreditasi Unggul',
            duration: '8 Semester • Daring',
            icon: 'terminal',
            description: 'Mempelajari rekayasa perangkat lunak, kecerdasan buatan, dan komputasi awan dengan praktikum virtual berbasis proyek.',
          },
          {
            id: 3,
            name: 'S1 Sistem Informasi',
            degree: 'S1',
            degree_label: 'Sarjana (S1)',
            accreditation: 'Akreditasi Unggul',
            duration: '8 Semester • Daring',
            icon: 'analytics',
            description: 'Mengintegrasikan analisis data bisnis, manajemen proyek TI, dan tata kelola sistem informasi perusahaan modern.',
          },
          {
            id: 4,
            name: 'S1 Manajemen',
            degree: 'S1',
            degree_label: 'Sarjana (S1)',
            accreditation: 'Akreditasi Unggul',
            duration: '8 Semester • Daring',
            icon: 'business_center',
            description: 'Membekali mahasiswa dengan strategi bisnis digital, manajemen keuangan, pemasaran modern, dan kewirausahaan.',
          },
          {
            id: 5,
            name: 'S1 Ilmu Komunikasi',
            degree: 'S1',
            degree_label: 'Sarjana (S1)',
            accreditation: 'Akreditasi Baik Sekali',
            duration: '8 Semester • Daring',
            icon: 'campaign',
            description: 'Mempelajari komunikasi massa, hubungan masyarakat digital, jurnalisme multimedia, dan strategi konten kreatif.',
          },
          {
            id: 6,
            name: 'S2 Magister Manajemen Digital',
            degree: 'S2',
            degree_label: 'Magister (S2)',
            accreditation: 'Akreditasi Unggul',
            duration: '4 Semester • Daring',
            icon: 'workspace_premium',
            description: 'Dirancang bagi profesional dan pimpinan organisasi untuk menguasai transformasi digital, analitik strategis, dan inovasi bisnis.',
          },
        ],

        facilities: [
          {
            id: 1,
            name: 'LMS Interaktif 24/7',
            icon: 'laptop_chromebook',
            tone: 'primary',
            description: 'Akses materi video, modul PDF, forum diskusi, dan pengumpulan tugas kapan saja dari perangkat laptop maupun ponsel.',
          },
          {
            id: 2,
            name: 'Perpustakaan Digital',
            icon: 'menu_book',
            tone: 'accent',
            description: 'Koleksi puluhan ribu buku elektronik, jurnal ilmiah terakreditasi nasional, dan referensi riset daring bebas akses.',
          },
          {
            id: 3,
            name: 'Tutorial Online',
            icon: 'video_chat',
            tone: 'primary',
            description: 'Sesi tatap muka virtual mingguan bersama dosen pengampu dan tutor untuk pendalaman materi serta diskusi interaktif.',
          },
          {
            id: 4,
            name: 'Layanan Konseling Akademik',
            icon: 'support_agent',
            tone: 'accent',
            description: 'Pendampingan dosen wali dan konselor mahasiswa untuk perencanaan studi, manajemen waktu, hingga penyusunan tugas akhir.',
          },
        ],

        news: [
          {
            id: 1,
            slug: 'universitas-jarak-jauh-nusantara-luncurkan-beasiswa-prestasi-daerah-3t',
            category: 'Berita Kampus',
            published_at: '24 Desember 2026',
            title: 'Universitas Jarak Jauh Nusantara Luncurkan Beasiswa Prestasi Daerah 3T Semester Genap 2026/2027',
            excerpt: 'Program beasiswa ini memberikan pembebasan biaya UKT hingga 100% bagi calon mahasiswa berprestasi dari wilayah terdepan, terluar, dan tertinggal.',
            content: 'Universitas Jarak Jauh Nusantara secara resmi membuka pendaftaran Beasiswa Prestasi Daerah 3T untuk Semester Genap Tahun Akademik 2026/2027.\n\nProgram ini menargetkan 500 calon mahasiswa baru dari wilayah terdepan, terluar, dan tertinggal di seluruh Indonesia dengan cakupan pembebasan biaya UKT hingga 100% selama masa studi normal serta subsidi kuota belajar bulanan.\n\nCalon penerima beasiswa cukup mendaftar secara daring melalui portal admisi Universitas Jarak Jauh Nusantara dan mengunggah surat keterangan domisili serta bukti prestasi akademik maupun nonakademik sebelum 15 Januari 2027.',
          },
          {
            id: 2,
            slug: 'kerja-sama-industri-teknologi-nasional',
            category: 'Kemitraan',
            published_at: '18 Desember 2026',
            title: 'Universitas Jarak Jauh Nusantara Gandeng 15 Perusahaan Teknologi untuk Magang Daring Terakreditasi',
            excerpt: 'Mahasiswa semester lima ke atas kini dapat mengikuti program magang daring bersertifikat yang dikonversi hingga 20 SKS.',
            content: 'Universitas Jarak Jauh Nusantara menandatangani nota kesepahaman dengan 15 perusahaan teknologi dan finansial nasional guna memperluas peluang magang jarak jauh (remote internship) bagi mahasiswa seluruh program studi.\n\nMelalui skema ini, mahasiswa dapat mengerjakan proyek industri secara daring dengan pendampingan mentor profesional dan dosen pembimbing, serta memperoleh konversi nilai hingga 20 SKS sesuai ketentuan kurikulum nasional.',
          },
          {
            id: 3,
            slug: 'pembaruan-lms-versi-4',
            category: 'Teknologi',
            published_at: '12 Desember 2026',
            title: 'Pembaruan LMS v4.2 Hadirkan Mode Hemat Kuota dan Akses Modul Luring',
            excerpt: 'Fitur unduh modul terkompresi membantu mahasiswa di wilayah dengan jaringan terbatas tetap nyaman belajar setiap hari.',
            content: 'Direktorat Teknologi Pembelajaran Universitas Jarak Jauh Nusantara meluncurkan pembaruan LMS v4.2 yang menghadirkan mode hemat kuota serta fitur penyimpanan modul PDF dan ringkasan materi untuk dibaca secara luring.\n\nPembaruan ini dikembangkan berdasarkan masukan mahasiswa dari berbagai daerah di Indonesia agar aktivitas membaca bahan ajar dan menyusun tugas tetap lancar meski koneksi internet sedang tidak stabil.',
          },
        ],

        announcements: [
          {
            id: 1,
            effective_date: '27 Desember 2026',
            title: 'Jadwal Registrasi Mata Kuliah & Pembayaran UKT Semester Genap 2026/2027',
            summary: 'Registrasi KRS dan pelunasan UKT dibuka mulai 4 hingga 25 Januari 2027 melalui portal akademik.',
            content: 'Diberitahukan kepada seluruh mahasiswa aktif Universitas Jarak Jauh Nusantara bahwa periode pengisian Kartu Rencana Studi (KRS) dan pembayaran UKT Semester Genap 2026/2027 dibuka pada tanggal 4 sampai 25 Januari 2027.\n\nMahasiswa disarankan berkonsultasi terlebih dahulu dengan dosen wali melalui fitur Konseling Akademik di LMS sebelum mengunci mata kuliah pilihan. Pembayaran dilakukan melalui kode Virtual Account resmi yang tertera di dasbor masing-masing.',
          },
          {
            id: 2,
            effective_date: '21 Desember 2026',
            title: 'Panduan Pelaksanaan Ujian Akhir Semester (UAS) Daring Berbasis Pengawasan',
            summary: 'Wajib melakukan uji perangkat kamera dan mikrofon paling lambat H-3 sebelum jadwal ujian.',
            content: 'Pelaksanaan Ujian Akhir Semester (UAS) Ganjil 2026/2027 dilaksanakan sepenuhnya secara daring melalui sistem ujian terenkripsi Universitas Jarak Jauh Nusantara.\n\nSeluruh peserta ujian diwajibkan melakukan simulasi uji perangkat (laptop, kamera web, dan peramban terbaru) paling lambat 3 hari sebelum sesi ujian dimulai untuk memastikan kelancaran verifikasi identitas.',
          },
          {
            id: 3,
            effective_date: '15 Desember 2026',
            title: 'Pemeliharaan Terjadwal Sistem LMS pada Akhir Pekan',
            summary: 'Peningkatan kapasitas server LMS dilaksanakan pada Minggu, 3 Januari 2027 pukul 00.00–04.00 WIB.',
            content: 'Dalam rangka peningkatan performa dan keamanan server menjelang Semester Genap, LMS Universitas Jarak Jauh Nusantara akan menjalani pemeliharaan terjadwal pada Minggu, 3 Januari 2027 pukul 00.00 hingga 04.00 WIB.\n\nSelama rentang waktu tersebut akses login sementara tidak tersedia. Mahasiswa diharapkan mengunduh modul yang dibutuhkan sebelum jadwal pemeliharaan dimulai.',
          },
          {
            id: 4,
            effective_date: '10 Desember 2026',
            title: 'Pendaftaran Yudisium & Wisuda Daring Periode I Tahun 2027',
            summary: 'Calon lulusan yang telah menyelesaikan revisi tugas akhir dapat mendaftar hingga 31 Januari 2027.',
            content: 'Mahasiswa tingkat akhir yang telah dinyatakan lulus sidang tugas akhir dan menuntaskan pengunggahan repositori perpustakaan digital dapat mengajukan pendaftaran Yudisium serta Wisuda Daring Periode I Tahun 2027.\n\nBerkas persyaratan diunggah melalui menu Layanan Kelulusan paling lambat 31 Januari 2027 pukul 23.59 WIB.',
          },
        ],

        // Entitas Modul Khusus dari Database: faq_categories & faqs
        faq_categories: Array.isArray(dbFaqCategories) ? dbFaqCategories : [],
        faqs: Array.isArray(dbFaqs) ? dbFaqs : [],

        selectedCategorySlug: 'semua',
        searchQuery: '',
        openFaqId: Array.isArray(dbFaqs) && dbFaqs.length > 0 ? dbFaqs[0].id : null,

        getActiveCategories() {
          return this.faq_categories
            .filter(function (cat) { return Boolean(cat.is_active); })
            .sort(function (a, b) {
              return (a.sort_order - b.sort_order) || (a.id - b.id);
            });
        },

        getPublishedFaqs() {
          return this.faqs
            .filter(function (faq) { return Boolean(faq.is_published); })
            .sort(function (a, b) {
              return (a.sort_order - b.sort_order) || (a.id - b.id);
            });
        },

        matchesSearch(faq) {
          var q = this.searchQuery.trim().toLowerCase();
          if (!q) return true;
          var catName = this.getCategoryName(faq.faq_category_id).toLowerCase();
          return (
            faq.question.toLowerCase().indexOf(q) !== -1 ||
            faq.answer.toLowerCase().indexOf(q) !== -1 ||
            catName.indexOf(q) !== -1
          );
        },

        getFilteredFaqs() {
          var self = this;
          return this.getPublishedFaqs().filter(function (faq) {
            var matchesCat =
              self.selectedCategorySlug === 'semua' ||
              self.getCategorySlug(faq.faq_category_id) === self.selectedCategorySlug;
            return matchesCat && self.matchesSearch(faq);
          });
        },

        getCategoryName(categoryId) {
          var cat = this.faq_categories.find(function (c) { return Number(c.id) === Number(categoryId); });
          return cat ? cat.name : 'Umum';
        },

        getCategorySlug(categoryId) {
          var cat = this.faq_categories.find(function (c) { return Number(c.id) === Number(categoryId); });
          return cat ? cat.slug : '';
        },

        getCategoryCount(categoryId) {
          var self = this;
          return this.getPublishedFaqs().filter(function (faq) {
            var inCategory = categoryId === null || Number(faq.faq_category_id) === Number(categoryId);
            return inCategory && self.matchesSearch(faq);
          }).length;
        },

        selectCategory(slug) {
          this.selectedCategorySlug = slug;
          var list = this.getFilteredFaqs();
          var openId = this.openFaqId;
          if (list.length > 0 && !list.some(function (item) { return item.id === openId; })) {
            this.openFaqId = list[0].id;
          }
        },

        toggleFaq(id) {
          this.openFaqId = this.openFaqId === id ? null : id;
        },

        resetFaqFilters() {
          this.searchQuery = '';
          this.selectedCategorySlug = 'semua';
          var published = this.getPublishedFaqs();
          this.openFaqId = published.length > 0 ? published[0].id : null;
        },

        jumpToFaqCategory(slug) {
          this.activeNav = 'pusat-bantuan';
          this.searchQuery = '';
          var hasCategory = this.getActiveCategories().some(function (c) { return c.slug === slug; });
          this.selectCategory(hasCategory ? slug : 'semua');
        },

        openDetailModal(item, badgeLabel) {
          this.detailModal = {
            open: true,
            badge: item.category || badgeLabel,
            date: item.published_at || item.effective_date || '',
            title: item.title,
            content: item.content,
          };
        },

        openAdmissionModal() {
          this.mobileMenuOpen = false;
          this.admissionModalOpen = true;
        },

        closeModals() {
          this.mobileMenuOpen = false;
          this.detailModal.open = false;
          this.admissionModalOpen = false;
        },

        init() {
          var self = this;
          var sectionNavMap = [
            { id: 'beranda', nav: 'beranda' },
            { id: 'profil', nav: 'profil' },
            { id: 'visi-misi', nav: 'profil' },
            { id: 'program-studi', nav: 'program-studi' },
            { id: 'fasilitas', nav: 'program-studi' },
            { id: 'berita', nav: 'berita' },
            { id: 'pusat-bantuan', nav: 'pusat-bantuan' },
          ];

          var updateActiveNav = function () {
            var scrollOffset = 140;
            var nearBottom =
              window.innerHeight + window.scrollY >=
              document.documentElement.scrollHeight - 24;

            if (nearBottom) {
              self.activeNav = 'pusat-bantuan';
              return;
            }

            var current = 'beranda';
            for (var i = 0; i < sectionNavMap.length; i++) {
              var item = sectionNavMap[i];
              var el = document.getElementById(item.id);
              if (!el) continue;
              if (el.getBoundingClientRect().top <= scrollOffset) {
                current = item.nav;
              }
            }
            self.activeNav = current;
          };

          window.addEventListener('scroll', updateActiveNav, { passive: true });
          updateActiveNav();
        },
      };
    };

    document.addEventListener('alpine:init', function () {
      Alpine.data('ujjnPortal', window.ujjnPortal);
    });
  </script>

  <!-- Alpine.js v3 Lokal via asset() (tanpa CDN eksternal) -->
  <script defer src="{{ asset('assets/js/alpine.min.js') }}"></script>

  <style>
    html, body {
      max-width: 100%;
      overflow-x: clip;
    }
    *, *::before, *::after {
      box-sizing: border-box;
    }
    .material-symbols-outlined {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      box-sizing: content-box;
      overflow: hidden;
      white-space: nowrap;
      direction: ltr;
      vertical-align: middle;
    }
    [x-cloak] { display: none !important; }
    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto; }
      *, *::before, *::after {
        transition-duration: 0.01ms !important;
        animation-duration: 0.01ms !important;
      }
    }
  </style>
</head>
<body class="min-h-screen w-full max-w-full overflow-x-clip bg-surface text-on-surface font-body antialiased selection:bg-accent-soft selection:text-primary">
  <div x-data="ujjnPortal" @keydown.escape.window="closeModals()" class="w-full max-w-full overflow-x-clip">
    <!-- Skip Link Aksesibilitas -->
    <a
      href="#konten-utama"
      class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:px-4 focus:py-2 focus:rounded-DEFAULT focus:bg-primary focus:text-on-primary focus:font-label focus:text-label-lg"
    >
      Lewati ke konten utama
    </a>

    <!-- 1. Navbar Fixed Top -->
    <header class="fixed top-0 inset-x-0 z-50 w-full max-w-full bg-surface-card/95 backdrop-blur-sm border-b border-outline-variant shadow-sm">
      <div class="w-full max-w-[1240px] mx-auto px-4 sm:px-page-margin h-16 lg:h-20 flex items-center justify-between gap-2 sm:gap-3 lg:gap-gutter-md min-w-0">
        <!-- Brand / Logo -->
        <a
          href="#beranda"
          @click="activeNav = 'beranda'; mobileMenuOpen = false"
          class="flex items-center gap-2 sm:gap-2.5 flex-1 md:flex-none min-w-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent rounded-DEFAULT"
        >
          <div class="w-8 h-8 sm:w-9 sm:h-9 lg:w-10 lg:h-10 rounded-DEFAULT bg-primary flex items-center justify-center shrink-0 shadow-xs border border-accent/30" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 3L2 8L12 13L22 8L12 3Z" fill="#FFFFFF"></path>
              <path d="M5 11.5V16.5C5 18.7 8.1 20.5 12 20.5C15.9 20.5 19 18.7 19 16.5V11.5L12 15L5 11.5Z" fill="#D4A359"></path>
            </svg>
          </div>
          <div class="flex flex-col min-w-0 max-w-[175px] sm:max-w-[240px] md:max-w-[190px] xl:max-w-[270px]">
            <span class="font-headline text-[12px] sm:text-[14px] xl:text-[15px] font-extrabold text-primary leading-[1.2] tracking-[-0.01em] break-words">
              Universitas Jarak Jauh Nusantara
            </span>
            <span class="hidden xl:inline font-label text-[11px] text-on-surface-variant leading-tight mt-0.5">
              Pendidikan Tinggi Daring Terakreditasi
            </span>
          </div>
        </a>

        <!-- Navigasi Desktop (selalu tampil di layar desktop 1366px via md:flex) -->
        <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-1 lg:gap-2 xl:gap-gutter-sm">
          <a
            href="#beranda"
            @click="activeNav = 'beranda'"
            :aria-current="activeNav === 'beranda' ? 'page' : null"
            :class="activeNav === 'beranda'
              ? 'bg-primary-container text-primary border-b-2 border-primary'
              : 'text-on-surface-variant hover:text-primary hover:bg-surface'"
            class="px-2.5 lg:px-3.5 py-2 rounded-DEFAULT font-label text-label-md lg:text-label-lg transition-colors duration-state-change whitespace-nowrap"
          >Beranda</a>
          <a
            href="#profil"
            @click="activeNav = 'profil'"
            :aria-current="activeNav === 'profil' ? 'page' : null"
            :class="activeNav === 'profil'
              ? 'bg-primary-container text-primary border-b-2 border-primary'
              : 'text-on-surface-variant hover:text-primary hover:bg-surface'"
            class="px-2.5 lg:px-3.5 py-2 rounded-DEFAULT font-label text-label-md lg:text-label-lg transition-colors duration-state-change whitespace-nowrap"
          >Profil</a>
          <a
            href="#program-studi"
            @click="activeNav = 'program-studi'"
            :aria-current="activeNav === 'program-studi' ? 'page' : null"
            :class="activeNav === 'program-studi'
              ? 'bg-primary-container text-primary border-b-2 border-primary'
              : 'text-on-surface-variant hover:text-primary hover:bg-surface'"
            class="px-2.5 lg:px-3.5 py-2 rounded-DEFAULT font-label text-label-md lg:text-label-lg transition-colors duration-state-change whitespace-nowrap"
          >Program Studi</a>
          <a
            href="#berita"
            @click="activeNav = 'berita'"
            :aria-current="activeNav === 'berita' ? 'page' : null"
            :class="activeNav === 'berita'
              ? 'bg-primary-container text-primary border-b-2 border-primary'
              : 'text-on-surface-variant hover:text-primary hover:bg-surface'"
            class="px-2.5 lg:px-3.5 py-2 rounded-DEFAULT font-label text-label-md lg:text-label-lg transition-colors duration-state-change whitespace-nowrap"
          >Berita</a>
          <a
            href="#pusat-bantuan"
            @click="activeNav = 'pusat-bantuan'"
            :aria-current="activeNav === 'pusat-bantuan' ? 'page' : null"
            :class="activeNav === 'pusat-bantuan'
              ? 'bg-primary-container text-primary border-b-2 border-primary'
              : 'text-on-surface-variant hover:text-primary hover:bg-surface'"
            class="px-2.5 lg:px-3.5 py-2 rounded-DEFAULT font-label text-label-md lg:text-label-lg transition-colors duration-state-change whitespace-nowrap"
          >Pusat Bantuan/FAQ</a>
        </nav>

        <!-- Aksi Kanan Navbar -->
        <div class="flex items-center gap-1.5 sm:gap-gutter-sm shrink-0">
          <button
            type="button"
            @click="openAdmissionModal()"
            class="inline-flex items-center justify-center min-h-[38px] sm:min-h-[40px] px-3 sm:px-gutter-lg py-2 lg:py-2.5 rounded-DEFAULT bg-primary text-on-primary font-label text-label-md sm:text-label-lg hover:bg-primary-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 transition-colors duration-state-change whitespace-nowrap shadow-xs"
          >
            <span class="sm:hidden">Daftar</span>
            <span class="hidden sm:inline">Daftar Sekarang</span>
          </button>

          <!-- Tombol Hamburger Mobile -->
          <button
            type="button"
            @click="mobileMenuOpen = !mobileMenuOpen"
            :aria-expanded="mobileMenuOpen.toString()"
            aria-controls="mobile-nav-drawer"
            aria-label="Buka atau tutup menu navigasi"
            class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-DEFAULT bg-surface text-primary border border-outline-variant hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent transition-colors duration-state-change shrink-0"
          >
            <span class="material-symbols-outlined text-headline-sm" aria-hidden="true" x-text="mobileMenuOpen ? 'close' : 'menu'">menu</span>
          </button>
        </div>
      </div>

      <!-- Menu Drawer Mobile (Alpine.js) -->
      <nav
        id="mobile-nav-drawer"
        x-cloak
        x-show="mobileMenuOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        aria-label="Navigasi Mobile"
        class="md:hidden px-4 py-3 bg-surface-card border-t border-outline-variant shadow-md"
      >
        <div class="flex flex-col gap-1">
          <a
            href="#beranda"
            @click="activeNav = 'beranda'; mobileMenuOpen = false"
            :class="activeNav === 'beranda' ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary'"
            class="px-3 py-2.5 rounded-DEFAULT font-label text-label-lg transition-colors duration-state-change"
          >Beranda</a>
          <a
            href="#profil"
            @click="activeNav = 'profil'; mobileMenuOpen = false"
            :class="activeNav === 'profil' ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary'"
            class="px-3 py-2.5 rounded-DEFAULT font-label text-label-lg transition-colors duration-state-change"
          >Profil</a>
          <a
            href="#program-studi"
            @click="activeNav = 'program-studi'; mobileMenuOpen = false"
            :class="activeNav === 'program-studi' ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary'"
            class="px-3 py-2.5 rounded-DEFAULT font-label text-label-lg transition-colors duration-state-change"
          >Program Studi</a>
          <a
            href="#berita"
            @click="activeNav = 'berita'; mobileMenuOpen = false"
            :class="activeNav === 'berita' ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary'"
            class="px-3 py-2.5 rounded-DEFAULT font-label text-label-lg transition-colors duration-state-change"
          >Berita</a>
          <a
            href="#pusat-bantuan"
            @click="activeNav = 'pusat-bantuan'; mobileMenuOpen = false"
            :class="activeNav === 'pusat-bantuan' ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary'"
            class="px-3 py-2.5 rounded-DEFAULT font-label text-label-lg transition-colors duration-state-change"
          >Pusat Bantuan/FAQ</a>
        </div>
      </nav>
    </header>

    <main id="konten-utama" class="w-full max-w-full overflow-x-clip pt-16 lg:pt-20">
      <!-- 2. Hero Section -->
      <section id="beranda" class="w-full max-w-full bg-surface-card border-b border-outline-variant scroll-mt-20">
        <div class="w-full max-w-[1240px] mx-auto px-4 sm:px-page-margin py-8 sm:py-section-sm lg:py-20">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="lg:col-span-6 min-w-0 flex flex-col gap-gutter-md lg:gap-gutter-lg">
              <div class="inline-flex w-fit max-w-full items-center gap-gutter-xs px-3 py-1.5 rounded-full bg-accent-soft text-on-accent-soft border border-accent-border">
                <span class="material-symbols-outlined text-label-lg text-accent-dark shrink-0" aria-hidden="true">verified</span>
                <span class="font-label text-label-sm sm:text-label-md break-words">Terakreditasi Nasional &bull; PDDikti Resmi</span>
              </div>

              <h1 class="font-display text-[28px] leading-[36px] sm:text-display-lg-mobile lg:text-display-lg text-on-surface text-balance break-words">
                Kuliah Berkualitas, Fleksibel dari Mana Saja
              </h1>

              <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant max-w-prose text-pretty break-words">
                Universitas Jarak Jauh Nusantara menghadirkan pendidikan tinggi daring yang terstruktur, inklusif, dan terjangkau bagi pelajar maupun profesional di seluruh Indonesia.
              </p>

              <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-gutter-sm sm:gap-gutter-md pt-1 w-full">
                <button
                  type="button"
                  @click="openAdmissionModal()"
                  class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-DEFAULT bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 transition-colors duration-state-change shadow-sm"
                >
                  <span>Daftar Mahasiswa Baru</span>
                </button>

                <a
                  href="#pusat-bantuan"
                  @click="activeNav = 'pusat-bantuan'"
                  class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-DEFAULT bg-surface-card text-primary border border-primary font-label text-label-lg hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 transition-colors duration-state-change"
                >
                  <span>Buka Pusat Bantuan</span>
                </a>
              </div>
            </div>

            <div class="lg:col-span-6 min-w-0">
              <div class="w-full max-w-full rounded-lg lg:rounded-xl overflow-hidden border border-accent-border bg-surface-alt shadow-sm">
                <img
                  src="{{ asset('assets/images/hero-mahasiswa.jpg') }}"
                  alt="Mahasiswa Universitas Jarak Jauh Nusantara belajar daring menggunakan laptop di ruang belajar yang nyaman"
                  width="1200"
                  height="800"
                  class="w-full max-w-full h-56 sm:h-80 lg:h-[380px] object-cover block"
                >
              </div>
            </div>
          </div>

          <!-- Bar Statistik (3 Kartu) -->
          <div class="mt-gutter-xl lg:mt-section-sm pt-gutter-lg lg:pt-gutter-xl border-t border-outline-variant grid grid-cols-1 md:grid-cols-3 gap-gutter-sm sm:gap-gutter-lg">
            <div class="min-w-0 flex items-center gap-gutter-md bg-surface rounded-md lg:rounded-lg p-gutter-md lg:p-gutter-lg border border-outline-variant">
              <div class="w-11 h-11 lg:w-12 lg:h-12 rounded-md bg-primary-container text-primary flex items-center justify-center shrink-0" aria-hidden="true">
                <span class="material-symbols-outlined">groups</span>
              </div>
              <div class="min-w-0">
                <p class="font-headline text-headline-sm lg:text-headline-md text-primary tabular-nums">15.000+</p>
                <p class="font-body text-body-md text-on-surface-variant">Mahasiswa Aktif</p>
              </div>
            </div>

            <div class="min-w-0 flex items-center gap-gutter-md bg-surface rounded-md lg:rounded-lg p-gutter-md lg:p-gutter-lg border border-outline-variant">
              <div class="w-11 h-11 lg:w-12 lg:h-12 rounded-md bg-accent-soft text-accent-dark border border-accent-border flex items-center justify-center shrink-0" aria-hidden="true">
                <span class="material-symbols-outlined">school</span>
              </div>
              <div class="min-w-0">
                <p class="font-headline text-headline-sm lg:text-headline-md text-primary tabular-nums">12</p>
                <p class="font-body text-body-md text-on-surface-variant">Program Studi Terakreditasi</p>
              </div>
            </div>

            <div class="min-w-0 flex items-center gap-gutter-md bg-surface rounded-md lg:rounded-lg p-gutter-md lg:p-gutter-lg border border-outline-variant">
              <div class="w-11 h-11 lg:w-12 lg:h-12 rounded-md bg-primary-container text-primary flex items-center justify-center shrink-0" aria-hidden="true">
                <span class="material-symbols-outlined">public</span>
              </div>
              <div class="min-w-0">
                <p class="font-headline text-headline-sm lg:text-headline-md text-primary tabular-nums">100%</p>
                <p class="font-body text-body-md text-on-surface-variant">Fleksibel Daring</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 3. Sambutan Rektor -->
      <section id="profil" class="w-full max-w-full py-gutter-xl sm:py-section-sm lg:py-section-lg bg-surface scroll-mt-20">
        <div class="w-full max-w-[1240px] mx-auto px-4 sm:px-page-margin">
          <div class="w-full max-w-full bg-surface-card border border-outline-variant rounded-lg lg:rounded-xl p-4 sm:p-gutter-xl shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="lg:col-span-4 min-w-0">
              <div class="w-full max-w-full rounded-md lg:rounded-lg overflow-hidden border border-accent-border bg-surface-alt">
                <img
                  src="{{ asset('assets/images/rektor-ujjn.jpg') }}"
                  alt="Potret Prof. Dr. Hendra Wijaya, M.Sc., Rektor Universitas Jarak Jauh Nusantara"
                  width="800"
                  height="900"
                  loading="lazy"
                  class="w-full max-w-full h-64 sm:h-80 lg:h-[360px] object-cover object-top block"
                >
              </div>
            </div>

            <div class="lg:col-span-8 min-w-0 flex flex-col gap-gutter-md">
              <span class="inline-flex w-fit items-center px-3 py-1 rounded-full bg-accent-soft text-on-accent-soft border border-accent-border font-label text-label-md">
                Sambutan Rektor
              </span>
              <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance break-words">
                Membuka Akses Pendidikan Tinggi Tanpa Batas Geografis
              </h2>
              <blockquote class="font-body text-body-md sm:text-body-lg text-on-surface-variant text-pretty break-words border-l-4 border-accent pl-4 lg:pl-gutter-lg">
                &ldquo;Di Universitas Jarak Jauh Nusantara, kami percaya bahwa jarak dan kesibukan bekerja tidak boleh menghalangi siapa pun untuk meraih gelar pendidikan tinggi yang bermutu. Melalui ekosistem pembelajaran digital yang terakreditasi dan pendampingan dosen yang responsif, kami berkomitmen melahirkan lulusan unggul dari Sabang hingga Merauke.&rdquo;
              </blockquote>
              <div class="pt-gutter-xs min-w-0">
                <p class="font-headline text-title-md lg:text-title-lg text-on-surface">Prof. Dr. Hendra Wijaya, M.Sc.</p>
                <p class="font-body text-body-md text-on-surface-variant">Rektor Universitas Jarak Jauh Nusantara</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 4. Visi & Misi -->
      <section id="visi-misi" class="w-full max-w-full pb-gutter-xl sm:pb-section-sm lg:pb-section-lg bg-surface scroll-mt-20">
        <div class="w-full max-w-[1240px] mx-auto px-4 sm:px-page-margin">
          <div class="mb-gutter-lg lg:mb-gutter-xl">
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Visi &amp; Misi Institusi</h2>
            <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant mt-gutter-xs">
              Landasan penyelenggaraan pendidikan tinggi jarak jauh yang inklusif dan berdaya saing nasional.
            </p>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md lg:gap-gutter-lg items-stretch">
            <!-- Kartu Visi -->
            <article class="lg:col-span-5 min-w-0 max-w-full bg-primary text-on-primary rounded-lg p-5 sm:p-gutter-lg lg:p-gutter-xl flex flex-col justify-between gap-gutter-lg shadow-sm border border-primary-dark">
              <div class="flex flex-col gap-gutter-md min-w-0">
                <div class="w-12 h-12 rounded-md bg-primary-dark border border-accent-light/30 flex items-center justify-center shrink-0" aria-hidden="true">
                  <span class="material-symbols-outlined text-accent-light">visibility</span>
                </div>
                <h3 class="font-headline text-headline-sm lg:text-headline-md text-on-primary">Visi Universitas Jarak Jauh Nusantara</h3>
                <p class="font-body text-body-md sm:text-body-lg text-on-primary/95 text-pretty break-words">
                  Menjadi universitas pendidikan jarak jauh terdepan di Indonesia yang menghadirkan pembelajaran digital berkualitas, inklusif, dan adaptif terhadap kebutuhan dunia kerja global pada tahun 2030.
                </p>
              </div>
              <div class="pt-gutter-md border-t border-accent-light/25 flex items-center gap-gutter-sm min-w-0">
                <span class="material-symbols-outlined text-label-lg text-accent-light shrink-0" aria-hidden="true">auto_awesome</span>
                <span class="font-label text-label-md text-on-primary/95 break-words">Inklusif &bull; Terakreditasi &bull; Prestisius</span>
              </div>
            </article>

            <!-- Kartu Misi -->
            <article class="lg:col-span-7 min-w-0 max-w-full bg-surface-card border border-outline-variant rounded-lg p-5 sm:p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg shadow-sm">
              <div class="flex items-center gap-gutter-md min-w-0">
                <div class="w-12 h-12 rounded-md bg-accent-soft text-accent-dark border border-accent-border flex items-center justify-center shrink-0" aria-hidden="true">
                  <span class="material-symbols-outlined">flag</span>
                </div>
                <h3 class="font-headline text-headline-sm lg:text-headline-md text-on-surface">Misi Universitas Jarak Jauh Nusantara</h3>
              </div>

              <ul class="flex flex-col gap-gutter-md min-w-0">
                <li class="flex items-start gap-gutter-sm sm:gap-gutter-md min-w-0">
                  <span class="material-symbols-outlined text-accent shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                  <p class="font-body text-body-md text-on-surface-variant text-pretty break-words min-w-0">
                    Menyelenggarakan kurikulum pendidikan tinggi berbasis teknologi digital yang mudah diakses dari seluruh wilayah Indonesia.
                  </p>
                </li>
                <li class="flex items-start gap-gutter-sm sm:gap-gutter-md min-w-0">
                  <span class="material-symbols-outlined text-accent shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                  <p class="font-body text-body-md text-on-surface-variant text-pretty break-words min-w-0">
                    Mengembangkan sistem tutorial daring, bahan ajar interaktif, dan evaluasi akademik yang transparan serta objektif.
                  </p>
                </li>
                <li class="flex items-start gap-gutter-sm sm:gap-gutter-md min-w-0">
                  <span class="material-symbols-outlined text-accent shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                  <p class="font-body text-body-md text-on-surface-variant text-pretty break-words min-w-0">
                    Menjalin kemitraan strategis dengan industri nasional guna memastikan relevansi kompetensi lulusan di dunia kerja.
                  </p>
                </li>
                <li class="flex items-start gap-gutter-sm sm:gap-gutter-md min-w-0">
                  <span class="material-symbols-outlined text-accent shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                  <p class="font-body text-body-md text-on-surface-variant text-pretty break-words min-w-0">
                    Memberikan layanan bimbingan akademik dan konseling mahasiswa jarak jauh yang humanis, cepat, dan responsif.
                  </p>
                </li>
              </ul>
            </article>
          </div>
        </div>
      </section>

      <!-- 5. Program Studi (6 Prodi: D3, S1, S2) -->
      <section id="program-studi" class="w-full max-w-full py-gutter-xl sm:py-section-sm lg:py-section-lg bg-surface-alt border-y border-outline-variant scroll-mt-20">
        <div class="w-full max-w-[1240px] mx-auto px-4 sm:px-page-margin">
          <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-lg lg:mb-gutter-xl">
            <div class="min-w-0">
              <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Program Studi Unggulan</h2>
              <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant mt-gutter-xs">
                Pilihan program Diploma (D3), Sarjana (S1), dan Magister (S2) terakreditasi dengan jadwal kuliah fleksibel sepenuhnya secara daring.
              </p>
            </div>
            <a
              href="#pusat-bantuan"
              @click="jumpToFaqCategory('pendaftaran')"
              class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-accent-dark transition-colors duration-state-change shrink-0"
            >
              <span>Tanya Persyaratan Masuk</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
            <template x-for="prodi in study_programs" :key="prodi.id">
              <article class="h-full min-w-0 max-w-full flex flex-col justify-between gap-gutter-md bg-surface-card text-on-surface border border-outline-variant rounded-lg p-5 sm:p-gutter-lg shadow-sm hover:border-accent hover:shadow-md transition-all duration-state-change">
                <div class="flex flex-col gap-gutter-sm min-w-0">
                  <header class="flex flex-wrap items-center justify-between gap-2">
                    <span
                      :class="prodi.degree === 'D3'
                        ? 'bg-accent-soft text-on-accent-soft border border-accent-border'
                        : (prodi.degree === 'S2' ? 'bg-primary-container text-primary border border-primary/20' : 'bg-primary text-on-primary')"
                      class="inline-flex items-center px-3 py-1 rounded-full font-label text-label-md"
                      x-text="prodi.degree_label"
                    ></span>
                    <span class="font-label text-label-sm text-on-surface-variant" x-text="prodi.accreditation"></span>
                  </header>
                  <div class="flex items-center gap-2 pt-1 min-w-0">
                    <span class="material-symbols-outlined text-primary shrink-0" aria-hidden="true" x-text="prodi.icon"></span>
                    <h3 class="font-headline text-title-lg text-on-surface break-words min-w-0" x-text="prodi.name"></h3>
                  </div>
                  <p class="font-body text-body-md text-on-surface-variant text-pretty break-words" x-text="prodi.description"></p>
                </div>
                <footer class="pt-gutter-sm border-t border-outline-variant flex flex-wrap items-center justify-between gap-2">
                  <span class="font-label text-label-md text-on-surface-variant" x-text="prodi.duration"></span>
                  <a
                    href="#pusat-bantuan"
                    @click="jumpToFaqCategory('pendaftaran')"
                    class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-accent-dark transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent rounded"
                  >
                    <span>Info Pendaftaran</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                  </a>
                </footer>
              </article>
            </template>
          </div>
        </div>
      </section>

      <!-- 6. Fasilitas Pembelajaran Daring (4 Kartu) -->
      <section id="fasilitas" class="w-full max-w-full py-gutter-xl sm:py-section-sm lg:py-section-lg bg-surface scroll-mt-20">
        <div class="w-full max-w-[1240px] mx-auto px-4 sm:px-page-margin">
          <div class="mb-gutter-lg lg:mb-gutter-xl">
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Fasilitas Pembelajaran Daring</h2>
            <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant mt-gutter-xs">
              Infrastruktur digital terpadu yang dirancang khusus untuk mendukung kelancaran studi jarak jauh Anda.
            </p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md lg:gap-gutter-lg items-stretch">
            <template x-for="fac in facilities" :key="fac.id">
              <article class="h-full min-w-0 max-w-full bg-surface-card border border-outline-variant rounded-lg p-4 sm:p-gutter-md lg:p-gutter-lg flex sm:flex-col items-start gap-gutter-md shadow-sm hover:border-accent transition-colors duration-state-change">
                <div
                  :class="fac.tone === 'primary' ? 'bg-primary-container text-primary' : 'bg-accent-soft text-accent-dark border border-accent-border'"
                  class="w-11 h-11 lg:w-12 lg:h-12 rounded-md flex items-center justify-center shrink-0"
                  aria-hidden="true"
                >
                  <span class="material-symbols-outlined" x-text="fac.icon"></span>
                </div>
                <div class="flex flex-col gap-1.5 min-w-0 flex-1">
                  <h3 class="font-headline text-title-md lg:text-title-lg text-on-surface break-words" x-text="fac.name"></h3>
                  <p class="font-body text-body-md text-on-surface-variant text-pretty break-words" x-text="fac.description"></p>
                </div>
              </article>
            </template>
          </div>
        </div>
      </section>

      <!-- 7. Berita & Pengumuman Terbaru -->
      <section id="berita" class="w-full max-w-full py-gutter-xl sm:py-section-sm lg:py-section-lg bg-surface-card border-y border-outline-variant scroll-mt-20">
        <div class="w-full max-w-[1240px] mx-auto px-4 sm:px-page-margin">
          <div class="mb-gutter-lg lg:mb-gutter-xl">
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Berita &amp; Pengumuman Terbaru</h2>
            <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant mt-gutter-xs">
              Informasi terkini seputar kegiatan kampus, jadwal registrasi, tutorial online, dan kebijakan akademik Universitas Jarak Jauh Nusantara.
            </p>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
            <!-- Kolom Kiri: Berita Kampus -->
            <div class="lg:col-span-7 min-w-0 max-w-full flex flex-col gap-gutter-lg">
              <!-- Berita Utama -->
              <article class="w-full max-w-full bg-surface border border-outline-variant rounded-lg lg:rounded-xl overflow-hidden shadow-sm">
                <img
                  src="{{ asset('assets/images/berita-seminar.jpg') }}"
                  alt="Mahasiswa Universitas Jarak Jauh Nusantara berdiskusi dalam seminar literasi digital di ruang perpustakaan modern"
                  width="1200"
                  height="675"
                  loading="lazy"
                  class="w-full max-w-full h-48 sm:h-64 lg:h-[280px] object-cover block"
                >
                <div class="p-4 sm:p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md min-w-0">
                  <div class="flex flex-wrap items-center gap-gutter-sm sm:gap-gutter-md">
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-primary-container text-primary font-label text-label-md" x-text="news[0].category">Berita Kampus</span>
                    <span class="font-label text-label-md text-on-surface-variant tabular-nums" x-text="news[0].published_at">24 Desember 2026</span>
                  </div>
                  <h3 class="font-headline text-title-lg sm:text-headline-md text-on-surface text-balance break-words" x-text="news[0].title">Universitas Jarak Jauh Nusantara Luncurkan Beasiswa Prestasi Daerah 3T Semester Genap 2026/2027</h3>
                  <p class="font-body text-body-md text-on-surface-variant text-pretty break-words" x-text="news[0].excerpt">Program beasiswa ini memberikan pembebasan biaya UKT hingga 100% bagi calon mahasiswa berprestasi dari wilayah terdepan, terluar, dan tertinggal.</p>
                  <button
                    type="button"
                    @click="openDetailModal(news[0], 'Berita Kampus')"
                    class="inline-flex w-fit items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-accent-dark transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent rounded"
                  >
                    <span>Baca Selengkapnya</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                  </button>
                </div>
              </article>

              <!-- Daftar Berita Tambahan -->
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <template x-for="item in news.slice(1)" :key="item.id">
                  <article class="min-w-0 max-w-full bg-surface border border-outline-variant rounded-lg p-4 sm:p-gutter-lg flex flex-col justify-between gap-gutter-sm shadow-sm hover:border-accent transition-colors duration-state-change">
                    <div class="flex flex-col gap-2 min-w-0">
                      <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-accent-soft text-on-accent-soft border border-accent-border font-label text-label-sm" x-text="item.category"></span>
                        <span class="font-label text-label-sm text-on-surface-variant tabular-nums" x-text="item.published_at"></span>
                      </div>
                      <h3 class="font-headline text-title-md text-on-surface text-balance break-words" x-text="item.title"></h3>
                      <p class="font-body text-body-md text-on-surface-variant text-pretty break-words" x-text="item.excerpt"></p>
                    </div>
                    <button
                      type="button"
                      @click="openDetailModal(item, 'Berita Kampus')"
                      class="inline-flex w-fit items-center gap-1 pt-2 font-label text-label-md text-primary hover:text-accent-dark transition-colors duration-state-change"
                    >
                      <span>Baca Detail</span>
                      <span class="material-symbols-outlined text-label-lg" aria-hidden="true">arrow_forward</span>
                    </button>
                  </article>
                </template>
              </div>
            </div>

            <!-- Kolom Kanan: Panel Pengumuman Akademik -->
            <aside class="lg:col-span-5 min-w-0 max-w-full w-full bg-surface border border-outline-variant rounded-lg lg:rounded-xl p-4 sm:p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md shadow-sm">
              <div class="flex items-center justify-between gap-gutter-sm pb-gutter-md border-b border-outline-variant">
                <h3 class="font-headline text-title-lg lg:text-headline-sm text-on-surface">Pengumuman Akademik</h3>
                <span class="material-symbols-outlined text-accent shrink-0" aria-hidden="true">campaign</span>
              </div>

              <div class="flex flex-col divide-y divide-outline-variant min-w-0">
                <template x-for="ann in announcements" :key="ann.id">
                  <button
                    type="button"
                    @click="openDetailModal(ann, 'Pengumuman Akademik')"
                    class="w-full min-w-0 py-gutter-md first:pt-0 last:pb-0 group text-left flex flex-col gap-gutter-xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent rounded"
                  >
                    <div class="flex items-center justify-between gap-2 w-full">
                      <span class="inline-flex w-fit items-center px-2.5 py-0.5 rounded-full bg-accent-soft text-on-accent-soft border border-accent-border font-label text-label-sm tabular-nums" x-text="ann.effective_date"></span>
                      <span class="material-symbols-outlined text-label-lg text-outline group-hover:text-primary transition-colors shrink-0" aria-hidden="true">chevron_right</span>
                    </div>
                    <span class="font-title text-title-md text-on-surface group-hover:text-primary transition-colors duration-state-change break-words" x-text="ann.title"></span>
                    <span class="font-body text-body-md text-on-surface-variant line-clamp-2 break-words" x-text="ann.summary"></span>
                  </button>
                </template>
              </div>
            </aside>
          </div>
        </div>
      </section>

      <!-- 8. Modul Khusus — Pusat Bantuan: FAQ Berkategori (Alpine.js + Database Laravel) -->
      <section id="pusat-bantuan" class="w-full max-w-full py-gutter-xl sm:py-section-sm lg:py-section-lg bg-surface-alt scroll-mt-20">
        <div class="w-full max-w-[960px] mx-auto px-4 sm:px-page-margin flex flex-col gap-gutter-lg lg:gap-gutter-xl">
          <!-- Header Modul FAQ -->
          <div class="text-left sm:text-center flex flex-col sm:items-center gap-gutter-sm min-w-0">
            <span class="inline-flex w-fit max-w-full items-center px-3 py-1 rounded-full bg-accent-soft text-on-accent-soft border border-accent-border font-label text-label-md">
              Modul Khusus &bull; Layanan Informasi Mandiri
            </span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface break-words">
              Pusat Bantuan &amp; FAQ Berkategori
            </h2>
            <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant max-w-prose text-pretty break-words">
              Temukan jawaban cepat seputar pendaftaran mahasiswa baru, pembayaran UKT, perkuliahan di LMS, dan pelaksanaan ujian daring.
            </p>
          </div>

          <!-- Kolom Pencarian Real-Time -->
          <div class="w-full max-w-full min-w-0 flex flex-col gap-gutter-xs">
            <label for="faq-search" class="sr-only">Cari topik pertanyaan FAQ</label>
            <div class="relative flex items-center w-full max-w-full min-w-0">
              <span class="material-symbols-outlined absolute left-3.5 sm:left-4 text-primary text-title-lg sm:text-headline-sm pointer-events-none" aria-hidden="true">search</span>
              <input
                id="faq-search"
                type="search"
                x-model="searchQuery"
                placeholder="Cari pendaftaran, UKT, LMS, ujian..."
                class="block w-full max-w-full min-w-0 pl-11 sm:pl-12 pr-10 sm:pr-12 py-3.5 sm:py-4 rounded-lg bg-surface-card text-on-surface placeholder:text-on-surface-variant border-2 border-accent-border focus:border-primary focus:ring-2 focus:ring-accent/30 font-body text-body-md sm:text-body-lg shadow-sm transition-colors duration-state-change"
              >
              <button
                type="button"
                x-cloak
                x-show="searchQuery.trim().length > 0"
                @click="searchQuery = ''"
                aria-label="Hapus kata kunci pencarian"
                class="absolute right-2.5 sm:right-3 inline-flex items-center justify-center w-8 h-8 rounded-full text-on-surface-variant hover:bg-primary-container hover:text-primary transition-colors"
              >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
              </button>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-2 px-0.5 min-w-0">
              <p class="font-body text-body-md text-on-surface-variant break-words min-w-0">
                Ketik kata kunci seperti &ldquo;pendaftaran&rdquo;, &ldquo;UKT&rdquo;, &ldquo;LMS&rdquo;, atau &ldquo;ujian&rdquo; untuk menyaring pertanyaan secara langsung.
              </p>
              <p class="font-label text-label-md text-primary tabular-nums shrink-0" aria-live="polite">
                Menampilkan <span x-text="getFilteredFaqs().length">{{ $faqs->count() }}</span> dari <span x-text="getPublishedFaqs().length">{{ $faqs->count() }}</span> pertanyaan
              </p>
            </div>
          </div>

          <!-- Filter Kategori Pill/Tab dengan Badge Jumlah Dinamis -->
          <div class="flex flex-col gap-gutter-lg w-full max-w-full min-w-0">
            <div role="tablist" aria-label="Filter Kategori FAQ" class="flex flex-wrap items-center justify-start sm:justify-center gap-2 sm:gap-gutter-sm w-full max-w-full">
              <!-- Tombol Semua -->
              <button
                role="tab"
                type="button"
                @click="selectCategory('semua')"
                :aria-selected="(selectedCategorySlug === 'semua').toString()"
                :class="selectedCategorySlug === 'semua'
                  ? 'bg-primary text-on-primary border-primary shadow-sm'
                  : 'bg-surface-card text-on-surface-variant border-outline-variant hover:border-accent hover:text-primary'"
                class="inline-flex items-center gap-2 min-h-[40px] max-w-full px-3 sm:px-gutter-md py-2 rounded-full border font-label text-label-md sm:text-label-lg transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent"
              >
                <span>Semua</span>
                <span
                  :class="selectedCategorySlug === 'semua'
                    ? 'bg-white/20 text-on-primary'
                    : 'bg-accent-soft text-on-accent-soft border border-accent-border'"
                  class="inline-flex items-center justify-center min-w-[24px] px-2 py-0.5 rounded-full font-label text-label-sm tabular-nums"
                  x-text="getCategoryCount(null)"
                >{{ $faqs->count() }}</span>
              </button>

              <!-- Tombol Per Kategori dari faq_categories -->
              <template x-for="category in getActiveCategories()" :key="category.id">
                <button
                  role="tab"
                  type="button"
                  @click="selectCategory(category.slug)"
                  :aria-selected="(selectedCategorySlug === category.slug).toString()"
                  :class="selectedCategorySlug === category.slug
                    ? 'bg-primary text-on-primary border-primary shadow-sm'
                    : 'bg-surface-card text-on-surface-variant border-outline-variant hover:border-accent hover:text-primary'"
                  class="inline-flex items-center gap-2 min-h-[40px] max-w-full px-3 sm:px-gutter-md py-2 rounded-full border font-label text-label-md sm:text-label-lg transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                >
                  <span x-text="category.name"></span>
                  <span
                    :class="selectedCategorySlug === category.slug
                      ? 'bg-white/20 text-on-primary'
                      : 'bg-accent-soft text-on-accent-soft border border-accent-border'"
                    class="inline-flex items-center justify-center min-w-[24px] px-2 py-0.5 rounded-full font-label text-label-sm tabular-nums"
                    x-text="getCategoryCount(category.id)"
                  ></span>
                </button>
              </template>
            </div>

            <!-- Daftar Pertanyaan Accordion (Alpine.js) -->
            <div id="faq-list" class="flex flex-col gap-gutter-sm w-full max-w-full min-w-0">
              <template x-for="faq in getFilteredFaqs()" :key="faq.id">
                <article
                  :class="openFaqId === faq.id ? 'border-primary/40 shadow-md' : 'border-outline-variant shadow-sm'"
                  class="w-full max-w-full min-w-0 bg-surface-card border rounded-md overflow-hidden transition-all duration-state-change"
                >
                  <h3>
                    <button
                      type="button"
                      @click="toggleFaq(faq.id)"
                      :aria-expanded="(openFaqId === faq.id).toString()"
                      :aria-controls="'faq-panel-' + faq.id"
                      :id="'faq-trigger-' + faq.id"
                      class="w-full max-w-full text-left flex items-center justify-between gap-3 sm:gap-gutter-md px-4 sm:px-gutter-lg py-4 cursor-pointer hover:bg-primary-container/50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent transition-colors duration-state-change"
                    >
                      <div class="flex flex-col gap-1 min-w-0 flex-1">
                        <span
                          class="inline-flex w-fit items-center px-2.5 py-0.5 rounded-full bg-accent-soft text-on-accent-soft border border-accent-border font-label text-[11px]"
                          x-text="getCategoryName(faq.faq_category_id)"
                        ></span>
                        <span class="font-title text-title-md text-on-surface break-words" x-text="faq.question"></span>
                      </div>
                      <span
                        :class="openFaqId === faq.id ? 'rotate-180 text-accent-dark' : 'text-primary'"
                        class="material-symbols-outlined transition-transform duration-accordion-toggle shrink-0"
                        aria-hidden="true"
                      >
                        expand_more
                      </span>
                    </button>
                  </h3>

                  <div
                    x-cloak
                    x-show="openFaqId === faq.id"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-1"
                    :id="'faq-panel-' + faq.id"
                    role="region"
                    :aria-labelledby="'faq-trigger-' + faq.id"
                    class="px-4 sm:px-gutter-lg py-4 bg-[#FDF7F8] border-t border-outline-variant/80 border-l-4 border-l-primary"
                  >
                    <p class="font-body text-body-md text-on-surface-variant text-pretty break-words leading-relaxed whitespace-pre-line" x-text="faq.answer"></p>
                  </div>
                </article>
              </template>

              <!-- Pesan Ramah Jika Hasil Pencarian Kosong -->
              <div
                x-cloak
                x-show="getFilteredFaqs().length === 0"
                class="w-full max-w-full bg-surface-card border border-outline-variant rounded-lg p-6 sm:p-gutter-xl text-center flex flex-col items-center gap-gutter-sm shadow-sm"
              >
                <div class="w-12 h-12 rounded-full bg-accent-soft text-accent-dark border border-accent-border flex items-center justify-center" aria-hidden="true">
                  <span class="material-symbols-outlined">search_off</span>
                </div>
                <h3 class="font-headline text-title-lg text-on-surface">Pertanyaan Belum Ditemukan</h3>
                <p class="font-body text-body-md text-on-surface-variant max-w-md text-pretty break-words">
                  Maaf, kami tidak menemukan pertanyaan yang cocok dengan kata kunci
                  &ldquo;<span class="font-semibold text-on-surface break-all" x-text="searchQuery"></span>&rdquo;
                  pada kategori ini. Silakan ubah kata kunci, tampilkan semua kategori, atau hubungi Layanan Bantuan Universitas Jarak Jauh Nusantara.
                </p>
                <button
                  type="button"
                  @click="resetFaqFilters()"
                  class="mt-1 inline-flex items-center gap-gutter-xs px-4 py-2 rounded-DEFAULT bg-primary text-on-primary font-label text-label-md hover:bg-primary-dark transition-colors duration-state-change"
                >
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">refresh</span>
                  <span>Tampilkan Semua Pertanyaan</span>
                </button>
              </div>
            </div>
          </div>

          <!-- Box CTA Kontak Bantuan Cepat -->
          <div class="w-full max-w-full bg-primary text-on-primary rounded-lg lg:rounded-xl p-5 sm:p-gutter-lg lg:p-gutter-xl flex flex-col md:flex-row items-start md:items-center justify-between gap-gutter-md lg:gap-gutter-lg shadow-sm border border-primary-dark">
            <div class="flex flex-col gap-gutter-xs min-w-0">
              <h3 class="font-headline text-title-lg lg:text-headline-sm text-on-primary">Masih butuh bantuan?</h3>
              <p class="font-body text-body-md text-on-primary/90 text-pretty break-words">
                Tim Layanan Bantuan Universitas Jarak Jauh Nusantara siap melayani konsultasi pendaftaran, pembayaran UKT, dan kendala LMS setiap Senin&ndash;Sabtu pukul 08.00&ndash;17.00 WIB.
              </p>
            </div>
            <a
              href="#kontak"
              class="w-full md:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-DEFAULT bg-accent-soft text-primary border border-accent-border font-label text-label-lg hover:bg-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-light transition-colors duration-state-change shrink-0"
            >
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">support_agent</span>
              <span>Hubungi Layanan Bantuan</span>
            </a>
          </div>
        </div>
      </section>
    </main>

    <!-- 9. Footer 4 Kolom -->
    <footer id="kontak" class="w-full max-w-full bg-primary-deep text-on-primary pt-gutter-xl sm:pt-section-sm pb-gutter-xl scroll-mt-20 border-t-4 border-accent">
      <div class="w-full max-w-[1240px] mx-auto px-4 sm:px-page-margin">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg lg:gap-gutter-xl pb-gutter-xl border-b border-white/15">
          <!-- Kolom 1: Profil Singkat Institusi -->
          <div class="flex flex-col gap-gutter-md min-w-0">
            <div class="flex items-center gap-gutter-sm min-w-0">
              <div class="w-9 h-9 rounded-DEFAULT bg-primary border border-accent-light/40 flex items-center justify-center shrink-0" aria-hidden="true">
                <span class="material-symbols-outlined text-accent-light">school</span>
              </div>
              <div class="flex flex-col min-w-0">
                <span class="font-headline text-title-md text-on-primary leading-tight break-words">Universitas Jarak Jauh Nusantara</span>
              </div>
            </div>
            <p class="font-body text-body-md text-on-primary/80 text-pretty break-words">
              Menyelenggarakan pendidikan tinggi berbasis digital yang terakreditasi, inklusif, dan menjangkau seluruh pelosok Indonesia.
            </p>
          </div>

          <!-- Kolom 2: Navigasi -->
          <div class="flex flex-col gap-gutter-sm min-w-0">
            <h3 class="font-headline text-title-md text-accent-light mb-gutter-xs">Navigasi</h3>
            <a href="#beranda" @click="activeNav = 'beranda'" class="font-body text-body-md text-on-primary/80 hover:text-on-primary transition-colors">Beranda</a>
            <a href="#profil" @click="activeNav = 'profil'" class="font-body text-body-md text-on-primary/80 hover:text-on-primary transition-colors">Profil &amp; Sambutan Rektor</a>
            <a href="#visi-misi" @click="activeNav = 'profil'" class="font-body text-body-md text-on-primary/80 hover:text-on-primary transition-colors">Visi &amp; Misi Institusi</a>
            <a href="#program-studi" @click="activeNav = 'program-studi'" class="font-body text-body-md text-on-primary/80 hover:text-on-primary transition-colors">Program Studi</a>
            <a href="#berita" @click="activeNav = 'berita'" class="font-body text-body-md text-on-primary/80 hover:text-on-primary transition-colors">Berita &amp; Pengumuman</a>
          </div>

          <!-- Kolom 3: Tautan Pusat Bantuan -->
          <div class="flex flex-col gap-gutter-sm min-w-0">
            <h3 class="font-headline text-title-md text-accent-light mb-gutter-xs">Pusat Bantuan</h3>
            <a href="#pusat-bantuan" @click="jumpToFaqCategory('pendaftaran')" class="font-body text-body-md text-on-primary/80 hover:text-on-primary transition-colors">Panduan Pendaftaran</a>
            <a href="#pusat-bantuan" @click="jumpToFaqCategory('pembayaran-ukt')" class="font-body text-body-md text-on-primary/80 hover:text-on-primary transition-colors">Informasi Pembayaran UKT</a>
            <a href="#pusat-bantuan" @click="jumpToFaqCategory('perkuliahan-lms')" class="font-body text-body-md text-on-primary/80 hover:text-on-primary transition-colors">Akses Portal LMS</a>
            <a href="#pusat-bantuan" @click="jumpToFaqCategory('ujian-daring')" class="font-body text-body-md text-on-primary/80 hover:text-on-primary transition-colors">Prosedur Ujian Daring</a>
          </div>

          <!-- Kolom 4: Kontak Resmi -->
          <div class="flex flex-col gap-gutter-sm min-w-0">
            <h3 class="font-headline text-title-md text-accent-light mb-gutter-xs">Kontak Resmi</h3>
            <p class="font-body text-body-md text-on-primary/80 flex items-start gap-gutter-sm min-w-0">
              <span class="material-symbols-outlined text-title-md shrink-0 mt-0.5 text-accent-light" aria-hidden="true">location_on</span>
              <span class="break-words min-w-0">Jl. Pendidikan Digital No. 45, Jakarta Selatan 12540</span>
            </p>
            <p class="font-body text-body-md text-on-primary/80 flex items-center gap-gutter-sm min-w-0">
              <span class="material-symbols-outlined text-title-md shrink-0 text-accent-light" aria-hidden="true">mail</span>
              <span class="break-all min-w-0">admisi@ujjn.ac.id</span>
            </p>
            <p class="font-body text-body-md text-on-primary/80 flex items-center gap-gutter-sm tabular-nums min-w-0">
              <span class="material-symbols-outlined text-title-md shrink-0 text-accent-light" aria-hidden="true">call</span>
              <span>(021) 5089-4400</span>
            </p>
            <p class="font-body text-body-md text-on-primary/80 flex items-center gap-gutter-sm min-w-0">
              <span class="material-symbols-outlined text-title-md shrink-0 text-accent-light" aria-hidden="true">schedule</span>
              <span>Senin&ndash;Sabtu, 08.00&ndash;17.00 WIB</span>
            </p>
          </div>
        </div>

        <div class="pt-gutter-lg flex flex-col sm:flex-row items-start sm:items-center justify-between gap-gutter-sm">
          <p class="font-body text-body-md text-on-primary/75 break-words">
            &copy; 2026 Universitas Jarak Jauh Nusantara. Seluruh hak cipta dilindungi.
          </p>
          <div class="flex flex-wrap items-center gap-4">
            <span class="font-label text-label-md text-on-primary/70">
              Pendidikan Tinggi Jarak Jauh Indonesia
            </span>
            <a
              href="{{ route('login') }}"
              class="inline-flex items-center gap-1 font-label text-label-md text-accent-light hover:text-on-primary underline underline-offset-4 transition-colors"
            >
              <span class="material-symbols-outlined text-[15px]" aria-hidden="true">admin_panel_settings</span>
              <span>Login Admin</span>
            </a>
          </div>
        </div>
      </div>
    </footer>

    <!-- Modal Detail Berita / Pengumuman -->
    <div
      x-cloak
      x-show="detailModal.open"
      x-transition.opacity
      class="fixed inset-0 z-[70] flex items-center justify-center p-4 bg-primary-deep/65 backdrop-blur-sm"
      role="dialog"
      aria-modal="true"
      aria-labelledby="detail-modal-title"
      @click.self="detailModal.open = false"
    >
      <div class="bg-surface-card border border-outline-variant rounded-xl max-w-2xl w-full max-h-[85vh] overflow-y-auto p-gutter-lg sm:p-gutter-xl shadow-xl flex flex-col gap-gutter-md">
        <div class="flex items-start justify-between gap-gutter-md">
          <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex px-3 py-1 rounded-full bg-primary-container text-primary font-label text-label-md" x-text="detailModal.badge"></span>
            <span class="font-label text-label-md text-on-surface-variant tabular-nums" x-text="detailModal.date"></span>
          </div>
          <button
            type="button"
            @click="detailModal.open = false"
            aria-label="Tutup jendela detail"
            class="inline-flex items-center justify-center w-9 h-9 rounded-DEFAULT border border-outline-variant text-on-surface-variant hover:bg-surface hover:text-primary transition-colors shrink-0"
          >
            <span class="material-symbols-outlined" aria-hidden="true">close</span>
          </button>
        </div>
        <h3 id="detail-modal-title" class="font-headline text-headline-sm sm:text-headline-md text-on-surface text-balance" x-text="detailModal.title"></h3>
        <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant leading-relaxed whitespace-pre-line" x-text="detailModal.content"></p>
        <div class="pt-gutter-md border-t border-outline-variant flex flex-wrap justify-end gap-gutter-sm">
          <button
            type="button"
            @click="detailModal.open = false"
            class="px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark transition-colors"
          >
            Tutup
          </button>
        </div>
      </div>
    </div>

    <!-- Modal Informasi Pendaftaran Mahasiswa Baru -->
    <div
      x-cloak
      x-show="admissionModalOpen"
      x-transition.opacity
      class="fixed inset-0 z-[70] flex items-center justify-center p-4 bg-primary-deep/65 backdrop-blur-sm"
      role="dialog"
      aria-modal="true"
      aria-labelledby="admission-modal-title"
      @click.self="admissionModalOpen = false"
    >
      <div class="bg-surface-card border border-outline-variant rounded-xl max-w-lg w-full max-h-[85vh] overflow-y-auto p-gutter-lg sm:p-gutter-xl shadow-xl flex flex-col gap-gutter-md">
        <div class="flex items-start justify-between gap-gutter-md">
          <span class="inline-flex px-3 py-1 rounded-full bg-accent-soft text-on-accent-soft border border-accent-border font-label text-label-md">
            Admisi Semester Genap 2026/2027
          </span>
          <button
            type="button"
            @click="admissionModalOpen = false"
            aria-label="Tutup informasi pendaftaran"
            class="inline-flex items-center justify-center w-9 h-9 rounded-DEFAULT border border-outline-variant text-on-surface-variant hover:bg-surface hover:text-primary transition-colors shrink-0"
          >
            <span class="material-symbols-outlined" aria-hidden="true">close</span>
          </button>
        </div>
        <h3 id="admission-modal-title" class="font-headline text-headline-sm text-on-surface">Alur Pendaftaran Mahasiswa Baru</h3>
        <ol class="flex flex-col gap-3 font-body text-body-md text-on-surface-variant list-decimal pl-5">
          <li>Siapkan pindaian KTP, ijazah SMA/SMK/MA sederajat (atau transkrip untuk jalur RPL/alih kredit), dan pas foto resmi.</li>
          <li>Pilih program studi jenjang D3, S1, atau S2 sesuai minat dan rencana karier Anda.</li>
          <li>Lakukan verifikasi berkas secara 100% daring tanpa tes tulis tatap muka dan selesaikan registrasi UKT.</li>
          <li>Dapatkan Nomor Induk Mahasiswa (NIM) serta akses penuh ke LMS Universitas Jarak Jauh Nusantara 24/7.</li>
        </ol>
        <div class="pt-gutter-md border-t border-outline-variant flex flex-col sm:flex-row justify-end gap-gutter-sm">
          <a
            href="#pusat-bantuan"
            @click="admissionModalOpen = false; jumpToFaqCategory('pendaftaran')"
            class="inline-flex items-center justify-center gap-gutter-xs px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark transition-colors"
          >
            <span>Lihat FAQ Pendaftaran</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
          </a>
          <button
            type="button"
            @click="admissionModalOpen = false"
            class="px-4 py-2.5 rounded-DEFAULT bg-surface text-on-surface border border-outline-variant font-label text-label-lg hover:bg-primary-container/50 transition-colors"
          >
            Tutup
          </button>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
