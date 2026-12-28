<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Panel Admin') — Universitas Jarak Jauh Nusantara</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#6B1D2F',
            'primary-dark': '#4F1322',
            'primary-deep': '#2B0C14',
            'primary-container': '#F7ECEF',
            accent: '#C9973E',
            'accent-light': '#D4A359',
            'accent-dark': '#9C7125',
            'accent-soft': '#FBF5E8',
            'on-accent-soft': '#6E4E16',
            'accent-border': '#E8D5B0',
            surface: '#FAF7F2',
            'surface-alt': '#F3ECE1',
            'on-surface': '#1F181A',
            'on-surface-variant': '#5C5154',
            'outline-variant': '#E6DDD0',
          },
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
          },
        },
      },
    };
  </script>
  <script defer src="{{ asset('assets/js/alpine.min.js') }}"></script>
  <style>
    .material-symbols-outlined {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      vertical-align: middle;
    }
    [x-cloak] { display: none !important; }
  </style>
</head>
<body class="min-h-screen bg-surface text-on-surface font-sans antialiased flex flex-col">
  <!-- Header Admin -->
  <header class="bg-primary-deep text-white shadow-sm sticky top-0 z-40 border-b border-accent/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex flex-wrap items-center justify-between gap-3">
      <div class="flex items-center gap-3 min-w-0">
        <a href="{{ route('admin.faqs.index') }}" class="flex items-center gap-2.5 min-w-0">
          <div class="w-9 h-9 rounded-lg bg-primary border border-accent-light/40 flex items-center justify-center shrink-0" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 3L2 8L12 13L22 8L12 3Z" fill="#FFFFFF"></path>
              <path d="M5 11.5V16.5C5 18.7 8.1 20.5 12 20.5C15.9 20.5 19 18.7 19 16.5V11.5L12 15L5 11.5Z" fill="#D4A359"></path>
            </svg>
          </div>
          <div class="min-w-0">
            <span class="block font-bold text-sm sm:text-base leading-tight break-words">Panel Admin — Universitas Jarak Jauh Nusantara</span>
            <span class="block text-xs text-accent-light/90 truncate">Manajemen Pusat Bantuan &amp; FAQ Berkategori</span>
          </div>
        </a>
      </div>

      <div class="flex flex-wrap items-center gap-2 sm:gap-3">
        <span class="hidden md:inline-flex items-center gap-1.5 text-xs bg-white/10 border border-white/15 px-3 py-1.5 rounded-full">
          <span class="material-symbols-outlined text-sm text-accent-light">person</span>
          <span>{{ auth()->user()->name }} ({{ auth()->user()->email }})</span>
        </span>

        <a
          href="{{ route('home') }}"
          class="inline-flex items-center gap-1.5 rounded-lg bg-accent-soft/15 hover:bg-accent-soft/25 border border-accent-light/35 px-3 py-2 text-xs sm:text-sm font-semibold text-white transition-colors"
        >
          <span class="material-symbols-outlined text-base text-accent-light">public</span>
          <span>Halaman Publik</span>
        </a>

        <form method="POST" action="{{ route('logout') }}" class="inline">
          @csrf
          <button
            type="submit"
            class="inline-flex items-center gap-1.5 rounded-lg bg-primary hover:bg-primary-dark border border-white/20 px-3 py-2 text-xs sm:text-sm font-semibold text-white transition-colors"
          >
            <span class="material-symbols-outlined text-base">logout</span>
            <span>Logout</span>
          </button>
        </form>
      </div>
    </div>

    <!-- Sub-Navigasi Modul CRUD -->
    <div class="bg-primary border-t border-white/10">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center gap-2 overflow-x-auto">
        <a
          href="{{ route('admin.faqs.index') }}"
          class="inline-flex items-center gap-2 px-4 py-3 text-sm font-semibold border-b-2 whitespace-nowrap transition-colors {{ request()->routeIs('admin.faqs.*') ? 'border-accent-light text-white' : 'border-transparent text-white/75 hover:text-white' }}"
        >
          <span class="material-symbols-outlined text-lg">quiz</span>
          <span>Pertanyaan FAQ</span>
        </a>
        <a
          href="{{ route('admin.faq-categories.index') }}"
          class="inline-flex items-center gap-2 px-4 py-3 text-sm font-semibold border-b-2 whitespace-nowrap transition-colors {{ request()->routeIs('admin.faq-categories.*') ? 'border-accent-light text-white' : 'border-transparent text-white/75 hover:text-white' }}"
        >
          <span class="material-symbols-outlined text-lg">category</span>
          <span>Kategori FAQ</span>
        </a>
      </div>
    </div>
  </header>

  <!-- Konten Utama -->
  <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
    @if (session('success'))
      <div
        x-data="{ show: true }"
        x-show="show"
        class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3.5 text-sm text-emerald-800 flex items-center justify-between gap-3 shadow-xs"
      >
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-emerald-600 text-xl shrink-0">check_circle</span>
          <span class="font-medium">{{ session('success') }}</span>
        </div>
        <button type="button" @click="show = false" aria-label="Tutup notifikasi" class="text-emerald-700 hover:text-emerald-900">
          <span class="material-symbols-outlined text-lg">close</span>
        </button>
      </div>
    @endif

    @if ($errors->any())
      <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3.5 text-sm text-red-700">
        <p class="font-bold flex items-center gap-1.5 mb-1">
          <span class="material-symbols-outlined text-lg">error</span>
          <span>Terdapat kesalahan pada input formulir:</span>
        </p>
        <ul class="list-disc pl-5 space-y-0.5">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @yield('content')
  </main>

  <footer class="border-t border-outline-variant bg-white py-4 px-4 text-center text-xs text-on-surface-variant">
    &copy; 2026 Panel Admin Universitas Jarak Jauh Nusantara &bull; Project 17
  </footer>
</body>
</html>
