<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\FaqCategory;
use Illuminate\View\View;

class PortalController extends Controller
{
    /**
     * Tampilkan halaman publik Portal UJJN dengan data FAQ berkategori dari database.
     */
    public function index(): View
    {
        $faqCategories = FaqCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'name', 'slug', 'description', 'sort_order', 'is_active']);

        $activeCategoryIds = $faqCategories->pluck('id');

        $faqs = Faq::query()
            ->where('is_published', true)
            ->whereIn('faq_category_id', $activeCategoryIds)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'faq_category_id', 'question', 'answer', 'sort_order', 'is_published']);

        return view('home', [
            'faqCategories' => $faqCategories,
            'faqs' => $faqs,
        ]);
    }
}
