<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewRequest;
use App\Models\Novel;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        $reviews = Review::latest()->get();

        return view('admin.reviews.index', compact('reviews'));
    }

    public function create(): View
    {
        return view('admin.reviews.form', [
            'review' => new Review(['rating' => 5, 'is_published' => true]),
            'isEdit' => false,
        ]);
    }

    public function store(ReviewRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['novel_id'] = $data['novel_id'] ?? Novel::query()->value('id');
        $data['is_published'] = $request->boolean('is_published');

        Review::create($data);

        return redirect()->route('admin.reviews.index')->with('status', 'Ulasan baru berhasil ditambahkan.');
    }

    public function edit(Review $review): View
    {
        return view('admin.reviews.form', [
            'review' => $review,
            'isEdit' => true,
        ]);
    }

    public function update(ReviewRequest $request, Review $review): RedirectResponse
    {
        $data = $request->validated();
        $data['novel_id'] = $data['novel_id'] ?? $review->novel_id;
        $data['is_published'] = $request->boolean('is_published');

        $review->update($data);

        return redirect()->route('admin.reviews.index')->with('status', 'Ulasan berhasil diperbarui.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return redirect()->route('admin.reviews.index')->with('status', 'Ulasan berhasil dihapus.');
    }
}
