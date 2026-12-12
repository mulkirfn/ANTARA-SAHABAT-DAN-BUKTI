<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\SceneRequest;
use App\Models\Scene;
use Illuminate\Http\JsonResponse;

class SceneApiController extends ApiController
{
    public function index(): JsonResponse
    {
        $scenes = Scene::with('barcodes')->orderBy('sort_order')->get();

        return $this->success($scenes, 'Daftar adegan berhasil diambil.');
    }

    public function store(SceneRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['novel_id'] = $this->resolveNovelId($data['novel_id'] ?? null);
        $data['sort_order'] = $data['sort_order'] ?? (Scene::max('sort_order') + 1);

        $scene = Scene::create($data)->load('barcodes');

        return $this->success($scene, 'Adegan berhasil ditambahkan.', 201);
    }

    public function show(Scene $scene): JsonResponse
    {
        return $this->success($scene->load('barcodes', 'novel'), 'Detail adegan berhasil diambil.');
    }

    public function update(SceneRequest $request, Scene $scene): JsonResponse
    {
        $data = $request->validated();
        $data['novel_id'] = $this->resolveNovelId($data['novel_id'] ?? $scene->novel_id);

        $scene->update($data);

        return $this->success($scene->fresh('barcodes'), 'Adegan berhasil diperbarui.');
    }

    public function destroy(Scene $scene): JsonResponse
    {
        $scene->delete();

        return $this->success(null, 'Adegan berhasil dihapus.');
    }
}
