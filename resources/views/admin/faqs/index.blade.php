@extends('admin.layouts.app')

@section('title', 'Kelola Pertanyaan FAQ')

@section('content')
  <!-- Header & Tombol Tambah -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
      <h1 class="text-2xl font-bold text-on-surface">Pertanyaan FAQ</h1>
      <p class="text-sm text-on-surface-variant mt-0.5">Kelola pertanyaan dan jawaban pada modul Pusat Bantuan Universitas Jarak Jauh Nusantara.</p>
    </div>
    <a
      href="{{ route('admin.faqs.create') }}"
      class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary hover:bg-primary-dark px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors"
    >
      <span class="material-symbols-outlined text-lg">add</span>
      <span>Tambah Pertanyaan FAQ</span>
    </a>
  </div>

  <!-- Ringkasan Statistik -->
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white border border-outline-variant rounded-xl p-4 flex items-center gap-3.5 shadow-sm">
      <div class="w-11 h-11 rounded-lg bg-primary-container text-primary flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined">quiz</span>
      </div>
      <div>
        <p class="text-2xl font-bold text-primary tabular-nums">{{ $totalFaqs }}</p>
        <p class="text-xs font-medium text-on-surface-variant">Total Pertanyaan FAQ</p>
      </div>
    </div>
    <div class="bg-white border border-outline-variant rounded-xl p-4 flex items-center gap-3.5 shadow-sm">
      <div class="w-11 h-11 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined">visibility</span>
      </div>
      <div>
        <p class="text-2xl font-bold text-emerald-700 tabular-nums">{{ $publishedFaqs }}</p>
        <p class="text-xs font-medium text-on-surface-variant">Ditampilkan di Publik</p>
      </div>
    </div>
    <div class="bg-white border border-outline-variant rounded-xl p-4 flex items-center gap-3.5 shadow-sm">
      <div class="w-11 h-11 rounded-lg bg-accent-soft border border-accent-border text-accent-dark flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined">category</span>
      </div>
      <div>
        <p class="text-2xl font-bold text-on-surface tabular-nums">{{ $totalCategories }}</p>
        <p class="text-xs font-medium text-on-surface-variant">Total Kategori FAQ</p>
      </div>
    </div>
  </div>

  <!-- Filter & Pencarian Admin -->
  <form method="GET" action="{{ route('admin.faqs.index') }}" class="bg-white border border-outline-variant rounded-2xl p-4 mb-6 shadow-sm flex flex-col md:flex-row gap-3">
    <div class="flex-1">
      <label for="q" class="sr-only">Cari pertanyaan atau jawaban</label>
      <input
        id="q"
        name="q"
        type="search"
        value="{{ $search }}"
        placeholder="Cari pertanyaan atau jawaban FAQ..."
        class="w-full rounded-lg border border-outline-variant px-3.5 py-2 text-sm focus:border-primary focus:ring-2 focus:ring-accent/30"
      >
    </div>
    <div class="w-full md:w-64">
      <label for="category_id" class="sr-only">Filter kategori</label>
      <select
        id="category_id"
        name="category_id"
        class="w-full rounded-lg border border-outline-variant px-3.5 py-2 text-sm focus:border-primary focus:ring-2 focus:ring-accent/30"
      >
        <option value="">Semua Kategori</option>
        @foreach ($categories as $cat)
          <option value="{{ $cat->id }}" {{ $selectedCategoryId === $cat->id ? 'selected' : '' }}>
            {{ $cat->name }}
          </option>
        @endforeach
      </select>
    </div>
    <div class="flex items-center gap-2">
      <button
        type="submit"
        class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-primary hover:bg-primary-dark px-4 py-2 text-sm font-semibold text-white transition-colors"
      >
        <span class="material-symbols-outlined text-base">filter_list</span>
        <span>Filter</span>
      </button>
      @if ($search !== '' || $selectedCategoryId > 0)
        <a
          href="{{ route('admin.faqs.index') }}"
          class="inline-flex items-center justify-center rounded-lg border border-outline-variant bg-white hover:bg-surface px-3.5 py-2 text-sm font-semibold text-on-surface-variant"
        >
          Reset
        </a>
      @endif
    </div>
  </form>

  <!-- Tabel Daftar Pertanyaan FAQ -->
  <div class="bg-white border border-outline-variant rounded-2xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-outline-variant text-sm">
        <thead class="bg-surface-alt text-left text-xs font-bold uppercase tracking-wide text-on-surface-variant">
          <tr>
            <th class="px-4 py-3.5 w-20">Urutan</th>
            <th class="px-4 py-3.5 w-44">Kategori</th>
            <th class="px-4 py-3.5">Pertanyaan &amp; Ringkasan Jawaban</th>
            <th class="px-4 py-3.5 text-center w-28">Status</th>
            <th class="px-4 py-3.5 text-right w-44">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant bg-white">
          @forelse ($faqs as $faq)
            <tr class="hover:bg-surface/80 transition-colors align-top">
              <td class="px-4 py-4 font-semibold text-primary tabular-nums">{{ $faq->sort_order }}</td>
              <td class="px-4 py-4">
                <span class="inline-flex items-center rounded-full bg-accent-soft border border-accent-border px-2.5 py-0.5 text-xs font-semibold text-on-accent-soft">
                  {{ $faq->category?->name ?? 'Tanpa Kategori' }}
                </span>
              </td>
              <td class="px-4 py-4">
                <p class="font-semibold text-on-surface">{{ $faq->question }}</p>
                <p class="text-xs text-on-surface-variant mt-1 line-clamp-2 max-w-2xl">{{ $faq->answer }}</p>
              </td>
              <td class="px-4 py-4 text-center">
                @if ($faq->is_published)
                  <span class="inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                    Terbit
                  </span>
                @else
                  <span class="inline-flex items-center rounded-full bg-amber-50 border border-amber-200 px-2.5 py-0.5 text-xs font-semibold text-amber-800">
                    Draf
                  </span>
                @endif
              </td>
              <td class="px-4 py-4 text-right">
                <div class="inline-flex items-center justify-end gap-2">
                  <a
                    href="{{ route('admin.faqs.edit', $faq) }}"
                    class="inline-flex items-center gap-1 rounded-lg border border-outline-variant bg-white hover:bg-primary-container hover:text-primary px-3 py-1.5 text-xs font-semibold text-on-surface transition-colors"
                  >
                    <span class="material-symbols-outlined text-sm">edit</span>
                    <span>Edit</span>
                  </a>
                  <form
                    method="POST"
                    action="{{ route('admin.faqs.destroy', $faq) }}"
                    onsubmit="return confirm('Hapus pertanyaan FAQ ini?');"
                    class="inline"
                  >
                    @csrf
                    @method('DELETE')
                    <button
                      type="submit"
                      class="inline-flex items-center gap-1 rounded-lg border border-red-200 bg-red-50 hover:bg-red-700 hover:text-white px-3 py-1.5 text-xs font-semibold text-red-700 transition-colors"
                    >
                      <span class="material-symbols-outlined text-sm">delete</span>
                      <span>Hapus</span>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-6 py-10 text-center text-on-surface-variant">
                Belum ada pertanyaan FAQ yang sesuai filter. Klik <strong>Tambah Pertanyaan FAQ</strong> untuk menambah data baru.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
