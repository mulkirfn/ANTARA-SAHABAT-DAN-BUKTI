<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ReviewRequest;
use App\Models\Review;
use Illuminate\Http\JsonResponse;

class ReviewApiController extends ApiController
{
    public function index(): JsonResponse
    {
        $reviews = Review::where('is_published', true)->latest()->get();

        return $this->success($reviews, 'Daftar ulasan berhasil diambil.');
    }

    public function store(ReviewRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['novel_id'] = $this->resolveNovelId($data['novel_id'] ?? null);
        $data['is_published'] = $request->boolean('is_published', true);

        $review = Review::create($data);

        return $this->success($review, 'Ulasan berhasil ditambahkan.', 201);
    }

    public function show(Review $review): JsonResponse
    {
        return $this->success($review, 'Detail ulasan berhasil diambil.');
    }

    public function update(ReviewRequest $request, Review $review): JsonResponse
    {
        $data = $request->validated();
        $data['novel_id'] = $this->resolveNovelId($data['novel_id'] ?? $review->novel_id);
        if ($request->has('is_published')) {
            $data['is_published'] = $request->boolean('is_published');
        }

        $review->update($data);

        return $this->success($review->fresh(), 'Ulasan berhasil diperbarui.');
    }

    public function destroy(Review $review): JsonResponse
    {
        $review->delete();

        return $this->success(null, 'Ulasan berhasil dihapus.');
    }
}
