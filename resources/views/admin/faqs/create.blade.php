@extends('admin.layouts.app')

@section('title', 'Tambah Pertanyaan FAQ')

@section('content')
  <div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-on-surface">Tambah Pertanyaan FAQ</h1>
        <p class="text-sm text-on-surface-variant mt-0.5">Tambahkan pertanyaan baru yang terhubung ke salah satu kategori FAQ.</p>
      </div>
      <a
        href="{{ route('admin.faqs.index') }}"
        class="inline-flex items-center gap-1.5 rounded-lg border border-outline-variant bg-white hover:bg-surface px-3.5 py-2 text-sm font-semibold text-on-surface"
      >
        <span class="material-symbols-outlined text-base">arrow_back</span>
        <span>Kembali</span>
      </a>
    </div>

    <div class="bg-white border border-outline-variant rounded-2xl shadow-sm p-6 sm:p-8">
      <form method="POST" action="{{ route('admin.faqs.store') }}" class="space-y-5">
        @csrf

        <div>
          <label for="faq_category_id" class="block text-sm font-semibold text-on-surface mb-1.5">Kategori FAQ <span class="text-red-600">*</span></label>
          <select
            id="faq_category_id"
            name="faq_category_id"
            required
            class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:ring-2 focus:ring-accent/25"
          >
            <option value="">-- Pilih Kategori FAQ --</option>
            @foreach ($categories as $cat)
              <option value="{{ $cat->id }}" {{ (string) old('faq_category_id') === (string) $cat->id ? 'selected' : '' }}>
                {{ $cat->name }}{{ $cat->is_active ? '' : ' (Nonaktif)' }}
              </option>
            @endforeach
          </select>
        </div>

        <div>
          <label for="question" class="block text-sm font-semibold text-on-surface mb-1.5">Pertanyaan <span class="text-red-600">*</span></label>
          <input
            id="question"
            name="question"
            type="text"
            value="{{ old('question') }}"
            required
            maxlength="255"
            placeholder="Contoh: Bagaimana cara mengajukan cuti akademik?"
            class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:ring-2 focus:ring-accent/25"
          >
        </div>

        <div>
          <label for="answer" class="block text-sm font-semibold text-on-surface mb-1.5">Jawaban <span class="text-red-600">*</span></label>
          <textarea
            id="answer"
            name="answer"
            rows="5"
            required
            placeholder="Tuliskan jawaban lengkap, formal, dan ramah bagi mahasiswa..."
            class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:ring-2 focus:ring-accent/25"
          >{{ old('answer') }}</textarea>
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
                name="is_published"
                value="1"
                {{ old('is_published', '1') ? 'checked' : '' }}
                class="rounded border-outline-variant text-primary focus:ring-accent"
              >
              <span>Terbitkan di halaman publik</span>
            </label>
          </div>
        </div>

        <div class="pt-4 border-t border-outline-variant flex items-center justify-end gap-3">
          <a
            href="{{ route('admin.faqs.index') }}"
            class="rounded-lg border border-outline-variant bg-white hover:bg-surface px-4 py-2.5 text-sm font-semibold text-on-surface"
          >
            Batal
          </a>
          <button
            type="submit"
            class="inline-flex items-center gap-2 rounded-lg bg-primary hover:bg-primary-dark px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors"
          >
            <span class="material-symbols-outlined text-base">save</span>
            <span>Simpan Pertanyaan</span>
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection
