<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\CharacterRequest;
use App\Models\Character;
use Illuminate\Http\JsonResponse;

class CharacterApiController extends ApiController
{
    public function index(): JsonResponse
    {
        $characters = Character::orderBy('sort_order')->get();

        return $this->success($characters, 'Daftar karakter berhasil diambil.');
    }

    public function store(CharacterRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['novel_id'] = $this->resolveNovelId($data['novel_id'] ?? null);
        $data['sort_order'] = $data['sort_order'] ?? (Character::max('sort_order') + 1);

        $character = Character::create($data);

        return $this->success($character, 'Karakter berhasil ditambahkan.', 201);
    }

    public function show(Character $character): JsonResponse
    {
        return $this->success($character->load('novel'), 'Detail karakter berhasil diambil.');
    }

    public function update(CharacterRequest $request, Character $character): JsonResponse
    {
        $data = $request->validated();
        $data['novel_id'] = $this->resolveNovelId($data['novel_id'] ?? $character->novel_id);

        $character->update($data);

        return $this->success($character->fresh(), 'Karakter berhasil diperbarui.');
    }

    public function destroy(Character $character): JsonResponse
    {
        $character->delete();

        return $this->success(null, 'Karakter berhasil dihapus.');
    }
}
