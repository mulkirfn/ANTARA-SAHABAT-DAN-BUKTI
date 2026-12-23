<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use App\Models\Novel;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $novel = Novel::with([
            'scenes.barcodes' => fn ($query) => $query->where('is_active', true),
            'characters',
            'faqs' => fn ($query) => $query->where('is_active', true),
            'reviews' => fn ($query) => $query->where('is_published', true)->latest(),
        ])->first();

        $reviews = $novel?->reviews ?? collect();

        return view('landing', [
            'novel' => $novel,
            'scenes' => $novel?->scenes ?? collect(),
            'characters' => $novel?->characters ?? collect(),
            'faqs' => $novel?->faqs ?? collect(),
            'reviews' => $reviews,
            'averageRating' => $reviews->count() ? round($reviews->avg('rating'), 1) : 0,
            'barcodesCount' => $novel ? $novel->barcodes()->where('barcodes.is_active', true)->count() : 0,
        ]);
    }

    public function storeReview(ReviewRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['novel_id'] = $data['novel_id'] ?? Novel::query()->value('id');
        $data['is_published'] = true;

        Review::create($data);

        return redirect()
            ->to(route('landing') . '#ulasan')
            ->with('review_status', 'Terima kasih! Ulasan Anda berhasil ditambahkan.');
    }

    public function guidebook(): View
    {
        $novel = Novel::with([
            'scenes.barcodes' => fn ($query) => $query->where('is_active', true),
            'characters',
        ])->first();

        return view('guidebook', [
            'novel' => $novel,
            'scenes' => $novel?->scenes ?? collect(),
            'characters' => $novel?->characters ?? collect(),
        ]);
    }
}
