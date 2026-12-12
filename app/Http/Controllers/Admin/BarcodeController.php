<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BarcodeRequest;
use App\Models\Barcode;
use App\Models\Scene;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BarcodeController extends Controller
{
    public function index(): View
    {
        $barcodes = Barcode::with('scene')->latest()->get();

        return view('admin.barcodes.index', compact('barcodes'));
    }

    public function create(): View
    {
        $scenes = Scene::orderBy('sort_order')->get();

        return view('admin.barcodes.form', [
            'barcode' => new Barcode(['is_active' => true]),
            'scenes' => $scenes,
            'isEdit' => false,
        ]);
    }

    public function store(BarcodeRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        Barcode::create($data);

        return redirect()->route('admin.barcodes.index')->with('status', 'Barcode AR berhasil ditambahkan.');
    }

    public function edit(Barcode $barcode): View
    {
        $scenes = Scene::orderBy('sort_order')->get();

        return view('admin.barcodes.form', [
            'barcode' => $barcode,
            'scenes' => $scenes,
            'isEdit' => true,
        ]);
    }

    public function update(BarcodeRequest $request, Barcode $barcode): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $barcode->update($data);

        return redirect()->route('admin.barcodes.index')->with('status', 'Barcode AR berhasil diperbarui.');
    }

    public function destroy(Barcode $barcode): RedirectResponse
    {
        $barcode->delete();

        return redirect()->route('admin.barcodes.index')->with('status', 'Barcode AR berhasil dihapus.');
    }
}
