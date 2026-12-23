<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NovelRequest;
use App\Models\Barcode;
use App\Models\Character;
use App\Models\Faq;
use App\Models\Novel;
use App\Models\Review;
use App\Models\Scene;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $novel = Novel::first();

        return view('admin.dashboard', [
            'novel' => $novel,
            'stats' => [
                'scenes' => Scene::count(),
                'barcodes' => Barcode::count(),
                'characters' => Character::count(),
                'faqs' => Faq::count(),
                'reviews' => Review::count(),
            ],
            'recentScenes' => Scene::withCount('barcodes')->orderBy('sort_order')->take(5)->get(),
        ]);
    }

    public function updateNovel(NovelRequest $request): RedirectResponse
    {
        $novel = Novel::firstOrFail();
        $novel->update($request->validated());

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'Informasi utama novel berhasil diperbarui.');
    }
}
