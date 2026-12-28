<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\FaqCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(Request $request): View
    {
        $categories = FaqCategory::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $selectedCategoryId = $request->integer('category_id');
        $search = trim((string) $request->query('q', ''));

        $faqsQuery = Faq::query()
            ->with('category')
            ->orderBy('sort_order')
            ->orderBy('id');

        if ($selectedCategoryId > 0) {
            $faqsQuery->where('faq_category_id', $selectedCategoryId);
        }

        if ($search !== '') {
            $faqsQuery->where(function ($query) use ($search) {
                $query->where('question', 'like', "%{$search}%")
                    ->orWhere('answer', 'like', "%{$search}%");
            });
        }

        return view('admin.faqs.index', [
            'faqs' => $faqsQuery->get(),
            'categories' => $categories,
            'selectedCategoryId' => $selectedCategoryId,
            'search' => $search,
            'totalFaqs' => Faq::count(),
            'publishedFaqs' => Faq::where('is_published', true)->count(),
            'totalCategories' => $categories->count(),
        ]);
    }

    public function create(): View
    {
        $categories = FaqCategory::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $nextOrder = ((int) Faq::max('sort_order')) + 1;

        return view('admin.faqs.create', [
            'categories' => $categories,
            'nextOrder' => $nextOrder,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'faq_category_id' => ['required', 'exists:faq_categories,id'],
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'faq_category_id.required' => 'Kategori FAQ wajib dipilih.',
            'faq_category_id.exists' => 'Kategori FAQ yang dipilih tidak valid.',
            'question.required' => 'Pertanyaan FAQ wajib diisi.',
            'question.max' => 'Pertanyaan maksimal 255 karakter.',
            'answer.required' => 'Jawaban FAQ wajib diisi.',
            'sort_order.integer' => 'Urutan tampil harus berupa angka bulat.',
        ]);

        Faq::create([
            'faq_category_id' => (int) $validated['faq_category_id'],
            'question' => $validated['question'],
            'answer' => $validated['answer'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()
            ->route('admin.faqs.index')
            ->with('success', 'Pertanyaan FAQ berhasil ditambahkan.');
    }

    public function edit(Faq $faq): View
    {
        $categories = FaqCategory::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.faqs.edit', [
            'faq' => $faq,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $validated = $request->validate([
            'faq_category_id' => ['required', 'exists:faq_categories,id'],
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'faq_category_id.required' => 'Kategori FAQ wajib dipilih.',
            'faq_category_id.exists' => 'Kategori FAQ yang dipilih tidak valid.',
            'question.required' => 'Pertanyaan FAQ wajib diisi.',
            'question.max' => 'Pertanyaan maksimal 255 karakter.',
            'answer.required' => 'Jawaban FAQ wajib diisi.',
            'sort_order.integer' => 'Urutan tampil harus berupa angka bulat.',
        ]);

        $faq->update([
            'faq_category_id' => (int) $validated['faq_category_id'],
            'question' => $validated['question'],
            'answer' => $validated['answer'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()
            ->route('admin.faqs.index')
            ->with('success', 'Pertanyaan FAQ berhasil diperbarui.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()
            ->route('admin.faqs.index')
            ->with('success', 'Pertanyaan FAQ berhasil dihapus.');
    }
}
