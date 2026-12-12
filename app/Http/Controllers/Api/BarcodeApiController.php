<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\BarcodeRequest;
use App\Models\Barcode;
use Illuminate\Http\JsonResponse;

class BarcodeApiController extends ApiController
{
    public function index(): JsonResponse
    {
        $barcodes = Barcode::with('scene')->latest()->get();

        return $this->success($barcodes, 'Daftar barcode AR berhasil diambil.');
    }

    public function store(BarcodeRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $barcode = Barcode::create($data)->load('scene');

        return $this->success($barcode, 'Barcode AR berhasil ditambahkan.', 201);
    }

    public function show(Barcode $barcode): JsonResponse
    {
        return $this->success($barcode->load('scene'), 'Detail barcode AR berhasil diambil.');
    }

    public function scan(string $code): JsonResponse
    {
        $barcode = Barcode::with('scene.novel')
            ->where('code', $code)
            ->where('is_active', true)
            ->first();

        if (! $barcode) {
            return $this->error('Barcode AR tidak ditemukan atau sedang nonaktif.', 404);
        }

        return $this->success($barcode, 'Marker barcode AR dikenali.');
    }

    public function update(BarcodeRequest $request, Barcode $barcode): JsonResponse
    {
        $data = $request->validated();
        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }

        $barcode->update($data);

        return $this->success($barcode->fresh('scene'), 'Barcode AR berhasil diperbarui.');
    }

    public function destroy(Barcode $barcode): JsonResponse
    {
        $barcode->delete();

        return $this->success(null, 'Barcode AR berhasil dihapus.');
    }
}
