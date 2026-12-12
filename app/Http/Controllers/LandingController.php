<?php

namespace App\Http\Controllers;

use App\Models\Novel;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $novel = Novel::with([
            'scenes.barcodes' => fn ($query) => $query->where('is_active', true),
            'characters',
            'faqs' => fn ($query) => $query->where('is_active', true),
        ])->first();

        return view('landing', [
            'novel' => $novel,
            'scenes' => $novel?->scenes ?? collect(),
            'characters' => $novel?->characters ?? collect(),
            'faqs' => $novel?->faqs ?? collect(),
            'barcodesCount' => $novel ? $novel->barcodes()->where('barcodes.is_active', true)->count() : 0,
        ]);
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
