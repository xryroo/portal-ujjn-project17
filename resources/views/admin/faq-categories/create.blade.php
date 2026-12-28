@extends('admin.layouts.app')

@section('title', 'Tambah Kategori FAQ')

@section('content')
  <div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-on-surface">Tambah Kategori FAQ</h1>
        <p class="text-sm text-on-surface-variant mt-0.5">Kategori baru akan langsung tampil pada filter FAQ publik bila berstatus Aktif.</p>
      </div>
      <a
        href="{{ route('admin.faq-categories.index') }}"
        class="inline-flex items-center gap-1.5 rounded-lg border border-outline-variant bg-white hover:bg-surface px-3.5 py-2 text-sm font-semibold text-on-surface"
      >
        <span class="material-symbols-outlined text-base">arrow_back</span>
        <span>Kembali</span>
      </a>
    </div>

    <div class="bg-white border border-outline-variant rounded-2xl shadow-sm p-6 sm:p-8">
      <form method="POST" action="{{ route('admin.faq-categories.store') }}" class="space-y-5">
        @csrf

        <div>
          <label for="name" class="block text-sm font-semibold text-on-surface mb-1.5">Nama Kategori <span class="text-red-600">*</span></label>
          <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name') }}"
            required
            maxlength="120"
            placeholder="Contoh: Beasiswa & Keringanan"
            class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:ring-2 focus:ring-accent/25"
          >
        </div>

        <div>
          <label for="slug" class="block text-sm font-semibold text-on-surface mb-1.5">Slug (opsional)</label>
          <input
            id="slug"
            name="slug"
            type="text"
            value="{{ old('slug') }}"
            maxlength="140"
            placeholder="Kosongkan untuk dibuat otomatis dari nama kategori"
            class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:ring-2 focus:ring-accent/25"
          >
          <p class="text-xs text-on-surface-variant mt-1">Slug digunakan sebagai pengenal unik URL/filter kategori (huruf kecil dan tanda hubung).</p>
        </div>

        <div>
          <label for="description" class="block text-sm font-semibold text-on-surface mb-1.5">Deskripsi Singkat</label>
          <textarea
            id="description"
            name="description"
            rows="3"
            maxlength="1000"
            placeholder="Penjelasan ringkas mengenai topik pertanyaan di kategori ini..."
            class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:ring-2 focus:ring-accent/25"
          >{{ old('description') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
          <div>
            <label for="sort_order" class="block text-sm font-semibold text-on-surface mb-1.5">Urutan Tampil</label>
            <input
              id="sort_order"
              name="sort_order"
              type="number"
              min="0"
              max="9999"
              value="{{ old('sort_order', $nextOrder) }}"
              class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:ring-2 focus:ring-accent/25"
            >
          </div>

          <div class="sm:pt-6">
            <label class="inline-flex items-center gap-2.5 text-sm font-semibold text-on-surface cursor-pointer">
              <input
                type="checkbox"
                name="is_active"
                value="1"
                {{ old('is_active', '1') ? 'checked' : '' }}
                class="rounded border-outline-variant text-primary focus:ring-accent"
              >
              <span>Aktifkan kategori di halaman publik</span>
            </label>
          </div>
        </div>

        <div class="pt-4 border-t border-outline-variant flex items-center justify-end gap-3">
          <a
            href="{{ route('admin.faq-categories.index') }}"
            class="rounded-lg border border-outline-variant bg-white hover:bg-surface px-4 py-2.5 text-sm font-semibold text-on-surface"
          >
            Batal
          </a>
          <button
            type="submit"
            class="inline-flex items-center gap-2 rounded-lg bg-primary hover:bg-primary-dark px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors"
          >
            <span class="material-symbols-outlined text-base">save</span>
            <span>Simpan Kategori</span>
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection
