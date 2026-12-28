<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FaqCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FaqCategoryController extends Controller
{
    public function index(): View
    {
        $categories = FaqCategory::query()
            ->withCount('faqs')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.faq-categories.index', [
            'categories' => $categories,
        ]);
    }

    public function create(): View
    {
        $nextOrder = ((int) FaqCategory::max('sort_order')) + 1;

        return view('admin.faq-categories.create', [
            'nextOrder' => $nextOrder,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $rawSlug = trim((string) $request->input('slug', ''));
        $request->merge([
            'slug' => Str::slug($rawSlug !== '' ? $rawSlug : (string) $request->input('name', '')),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:140', 'unique:faq_categories,slug'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'slug.required' => 'Slug kategori tidak boleh kosong.',
            'slug.unique' => 'Slug kategori sudah digunakan, silakan gunakan nama/slug lain.',
            'sort_order.integer' => 'Urutan tampil harus berupa angka bulat.',
        ]);

        FaqCategory::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.faq-categories.index')
            ->with('success', 'Kategori FAQ berhasil ditambahkan.');
    }

    public function edit(FaqCategory $faqCategory): View
    {
        return view('admin.faq-categories.edit', [
            'category' => $faqCategory,
        ]);
    }

    public function update(Request $request, FaqCategory $faqCategory): RedirectResponse
    {
        $rawSlug = trim((string) $request->input('slug', ''));
        $request->merge([
            'slug' => Str::slug($rawSlug !== '' ? $rawSlug : (string) $request->input('name', '')),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => [
                'required',
                'string',
                'max:140',
                Rule::unique('faq_categories', 'slug')->ignore($faqCategory->id),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'slug.required' => 'Slug kategori tidak boleh kosong.',
            'slug.unique' => 'Slug kategori sudah digunakan oleh kategori lain.',
            'sort_order.integer' => 'Urutan tampil harus berupa angka bulat.',
        ]);

        $faqCategory->update([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.faq-categories.index')
            ->with('success', 'Kategori FAQ berhasil diperbarui.');
    }

    public function destroy(FaqCategory $faqCategory): RedirectResponse
    {
        $name = $faqCategory->name;
        $faqCategory->delete();

        return redirect()
            ->route('admin.faq-categories.index')
            ->with('success', "Kategori FAQ \"{$name}\" beserta pertanyaan terkait berhasil dihapus.");
    }
}
