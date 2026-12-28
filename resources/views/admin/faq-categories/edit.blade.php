@extends('admin.layouts.app')

@section('title', 'Edit Kategori FAQ')

@section('content')
  <div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-on-surface">Edit Kategori FAQ</h1>
        <p class="text-sm text-on-surface-variant mt-0.5">Perbarui informasi kategori &ldquo;{{ $category->name }}&rdquo;.</p>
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
      <form method="POST" action="{{ route('admin.faq-categories.update', $category) }}" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
          <label for="name" class="block text-sm font-semibold text-on-surface mb-1.5">Nama Kategori <span class="text-red-600">*</span></label>
          <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $category->name) }}"
            required
            maxlength="120"
            class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:ring-2 focus:ring-accent/25"
          >
        </div>

        <div>
          <label for="slug" class="block text-sm font-semibold text-on-surface mb-1.5">Slug</label>
          <input
            id="slug"
            name="slug"
            type="text"
            value="{{ old('slug', $category->slug) }}"
            maxlength="140"
            class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:ring-2 focus:ring-accent/25"
          >
        </div>

        <div>
          <label for="description" class="block text-sm font-semibold text-on-surface mb-1.5">Deskripsi Singkat</label>
          <textarea
            id="description"
            name="description"
            rows="3"
            maxlength="1000"
            class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:ring-2 focus:ring-accent/25"
          >{{ old('description', $category->description) }}</textarea>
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
              value="{{ old('sort_order', $category->sort_order) }}"
              class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:ring-2 focus:ring-accent/25"
            >
          </div>

          <div class="sm:pt-6">
            <label class="inline-flex items-center gap-2.5 text-sm font-semibold text-on-surface cursor-pointer">
              <input
                type="checkbox"
                name="is_active"
                value="1"
                {{ old('is_active', $category->is_active) ? 'checked' : '' }}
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
            <span>Perbarui Kategori</span>
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection
