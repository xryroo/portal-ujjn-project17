<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin — Universitas Jarak Jauh Nusantara</title>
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
  <style>
    .material-symbols-outlined {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      vertical-align: middle;
    }
  </style>
</head>
<body class="min-h-screen bg-surface text-on-surface font-sans antialiased flex flex-col justify-center py-10 px-4">
  <div class="w-full max-w-md mx-auto">
    <!-- Brand -->
    <div class="flex flex-col items-center text-center mb-6">
      <a href="{{ route('home') }}" class="flex items-center gap-3 mb-3">
        <div class="w-11 h-11 rounded-xl bg-primary border border-accent/40 flex items-center justify-center shadow-sm shrink-0" aria-hidden="true">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 3L2 8L12 13L22 8L12 3Z" fill="#FFFFFF"></path>
            <path d="M5 11.5V16.5C5 18.7 8.1 20.5 12 20.5C15.9 20.5 19 18.7 19 16.5V11.5L12 15L5 11.5Z" fill="#D4A359"></path>
          </svg>
        </div>
        <div class="text-left">
          <span class="block text-base sm:text-lg font-extrabold text-primary leading-tight">Universitas Jarak Jauh Nusantara</span>
          <span class="block text-xs font-semibold text-on-surface-variant">Panel Administrasi Portal</span>
        </div>
      </a>
      <h1 class="text-2xl font-bold text-on-surface">Masuk ke Panel Admin</h1>
      <p class="text-sm text-on-surface-variant mt-1">Kelola kategori dan pertanyaan Pusat Bantuan (FAQ) Universitas Jarak Jauh Nusantara.</p>
    </div>

    <!-- Card Login -->
    <div class="bg-white border border-outline-variant rounded-2xl shadow-sm p-6 sm:p-8">
      @if (session('status'))
        <div class="mb-5 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-center gap-2">
          <span class="material-symbols-outlined text-lg shrink-0">check_circle</span>
          <span>{{ session('status') }}</span>
        </div>
      @endif

      @if ($errors->any())
        <div class="mb-5 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
          <div class="font-semibold flex items-center gap-1.5 mb-1">
            <span class="material-symbols-outlined text-lg">error</span>
            <span>Login gagal</span>
          </div>
          <ul class="list-disc pl-5 space-y-0.5">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
        @csrf

        <div>
          <label for="email" class="block text-sm font-semibold text-on-surface mb-1.5">Email Admin</label>
          <input
            id="email"
            name="email"
            type="email"
            value="{{ old('email') }}"
            required
            autofocus
            autocomplete="email"
            placeholder="admin@ujjn.ac.id"
            class="w-full rounded-lg border border-outline-variant bg-white px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-accent/30"
          >
        </div>

        <div>
          <label for="password" class="block text-sm font-semibold text-on-surface mb-1.5">Kata Sandi</label>
          <input
            id="password"
            name="password"
            type="password"
            required
            autocomplete="current-password"
            placeholder="Masukkan kata sandi"
            class="w-full rounded-lg border border-outline-variant bg-white px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-accent/30"
          >
        </div>

        <div class="flex items-center justify-between">
          <label class="inline-flex items-center gap-2 text-sm text-on-surface-variant cursor-pointer">
            <input
              type="checkbox"
              name="remember"
              value="1"
              {{ old('remember') ? 'checked' : '' }}
              class="rounded border-outline-variant text-primary focus:ring-accent"
            >
            <span>Ingat sesi login</span>
          </label>
        </div>

        <button
          type="submit"
          class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-white hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2 transition-colors shadow-sm"
        >
          <span class="material-symbols-outlined text-lg">login</span>
          <span>Masuk ke Panel Admin</span>
        </button>
      </form>

      <!-- Info Akun Demo untuk Pengujian -->
      <div class="mt-6 rounded-xl bg-accent-soft border border-accent-border p-4 text-xs text-on-surface-variant">
        <p class="font-bold text-primary flex items-center gap-1.5 mb-1.5">
          <span class="material-symbols-outlined text-base text-accent-dark">info</span>
          <span>Akun Demo Admin (Pengujian)</span>
        </p>
        <p>Email: <code class="font-semibold text-on-surface">admin@ujjn.ac.id</code></p>
        <p class="mt-0.5">Password: <code class="font-semibold text-on-surface">password123</code></p>
      </div>
    </div>

    <!-- Kembali ke Portal Publik -->
    <div class="mt-5 text-center">
      <a
        href="{{ route('home') }}"
        class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-accent-dark transition-colors"
      >
        <span class="material-symbols-outlined text-lg">arrow_back</span>
        <span>Kembali ke Halaman Publik Universitas Jarak Jauh Nusantara</span>
      </a>
    </div>
  </div>
</body>
</html>
