@extends('admin.layouts.app')

@section('title', 'Kelola Kategori FAQ')

@section('content')
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
      <h1 class="text-2xl font-bold text-on-surface">Kategori FAQ</h1>
      <p class="text-sm text-on-surface-variant mt-0.5">Kelola daftar kategori Pusat Bantuan yang tampil di halaman publik Universitas Jarak Jauh Nusantara.</p>
    </div>
    <a
      href="{{ route('admin.faq-categories.create') }}"
      class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary hover:bg-primary-dark px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors"
    >
      <span class="material-symbols-outlined text-lg">add</span>
      <span>Tambah Kategori</span>
    </a>
  </div>

  <div class="bg-white border border-outline-variant rounded-2xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-outline-variant text-sm">
        <thead class="bg-surface-alt text-left text-xs font-bold uppercase tracking-wide text-on-surface-variant">
          <tr>
            <th class="px-4 py-3.5 w-20">Urutan</th>
            <th class="px-4 py-3.5">Nama &amp; Deskripsi</th>
            <th class="px-4 py-3.5">Slug</th>
            <th class="px-4 py-3.5 text-center">Jumlah FAQ</th>
            <th class="px-4 py-3.5 text-center">Status</th>
            <th class="px-4 py-3.5 text-right w-44">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant bg-white">
          @forelse ($categories as $category)
            <tr class="hover:bg-surface/80 transition-colors">
              <td class="px-4 py-4 font-semibold text-primary tabular-nums">{{ $category->sort_order }}</td>
              <td class="px-4 py-4">
                <p class="font-semibold text-on-surface">{{ $category->name }}</p>
                @if ($category->description)
                  <p class="text-xs text-on-surface-variant mt-0.5 max-w-md">{{ $category->description }}</p>
                @endif
              </td>
              <td class="px-4 py-4">
                <code class="rounded bg-surface border border-outline-variant px-2 py-0.5 text-xs text-on-surface-variant">{{ $category->slug }}</code>
              </td>
              <td class="px-4 py-4 text-center">
                <span class="inline-flex items-center justify-center min-w-[28px] px-2.5 py-0.5 rounded-full bg-accent-soft border border-accent-border text-on-accent-soft text-xs font-bold tabular-nums">
                  {{ $category->faqs_count }}
                </span>
              </td>
              <td class="px-4 py-4 text-center">
                @if ($category->is_active)
                  <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                    Aktif
                  </span>
                @else
                  <span class="inline-flex items-center gap-1 rounded-full bg-stone-100 border border-stone-200 px-2.5 py-0.5 text-xs font-semibold text-stone-600">
                    Nonaktif
                  </span>
                @endif
              </td>
              <td class="px-4 py-4 text-right">
                <div class="inline-flex items-center justify-end gap-2">
                  <a
                    href="{{ route('admin.faq-categories.edit', $category) }}"
                    class="inline-flex items-center gap-1 rounded-lg border border-outline-variant bg-white hover:bg-primary-container hover:text-primary px-3 py-1.5 text-xs font-semibold text-on-surface transition-colors"
                  >
                    <span class="material-symbols-outlined text-sm">edit</span>
                    <span>Edit</span>
                  </a>
                  <form
                    method="POST"
                    action="{{ route('admin.faq-categories.destroy', $category) }}"
                    onsubmit="return confirm('Hapus kategori &quot;{{ addslashes($category->name) }}&quot;? Semua pertanyaan FAQ di kategori ini juga akan terhapus.');"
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
              <td colspan="6" class="px-6 py-10 text-center text-on-surface-variant">
                Belum ada kategori FAQ. Silakan klik tombol <strong>Tambah Kategori</strong> untuk membuat kategori pertama.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
