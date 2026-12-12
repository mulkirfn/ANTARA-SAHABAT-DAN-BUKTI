<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\FaqRequest;
use App\Models\Faq;
use Illuminate\Http\JsonResponse;

class FaqApiController extends ApiController
{
    public function index(): JsonResponse
    {
        $faqs = Faq::orderBy('sort_order')->get();

        return $this->success($faqs, 'Daftar FAQ berhasil diambil.');
    }

    public function store(FaqRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['novel_id'] = $this->resolveNovelId($data['novel_id'] ?? null);
        $data['sort_order'] = $data['sort_order'] ?? (Faq::max('sort_order') + 1);
        $data['is_active'] = $request->boolean('is_active', true);

        $faq = Faq::create($data);

        return $this->success($faq, 'FAQ berhasil ditambahkan.', 201);
    }

    public function show(Faq $faq): JsonResponse
    {
        return $this->success($faq, 'Detail FAQ berhasil diambil.');
    }

    public function update(FaqRequest $request, Faq $faq): JsonResponse
    {
        $data = $request->validated();
        $data['novel_id'] = $this->resolveNovelId($data['novel_id'] ?? $faq->novel_id);
        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }

        $faq->update($data);

        return $this->success($faq->fresh(), 'FAQ berhasil diperbarui.');
    }

    public function destroy(Faq $faq): JsonResponse
    {
        $faq->delete();

        return $this->success(null, 'FAQ berhasil dihapus.');
    }
}
