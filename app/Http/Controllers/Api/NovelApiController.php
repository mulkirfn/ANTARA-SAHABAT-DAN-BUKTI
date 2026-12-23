<?php

namespace App\Http\Controllers\Api;

use App\Models\Novel;
use Illuminate\Http\JsonResponse;

class NovelApiController extends ApiController
{
    public function show(): JsonResponse
    {
        $novel = Novel::with(['scenes.barcodes', 'characters', 'faqs', 'reviews'])->first();

        if (! $novel) {
            return $this->error('Data novel belum tersedia.', 404);
        }

        return $this->success($novel, 'Data novel berhasil diambil.');
    }
}
