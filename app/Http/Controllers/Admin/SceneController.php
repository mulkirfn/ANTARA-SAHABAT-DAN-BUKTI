<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SceneRequest;
use App\Models\Novel;
use App\Models\Scene;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SceneController extends Controller
{
    public function index(): View
    {
        $scenes = Scene::withCount('barcodes')->orderBy('sort_order')->get();

        return view('admin.scenes.index', compact('scenes'));
    }

    public function create(): View
    {
        return view('admin.scenes.form', [
            'scene' => new Scene(['chapter_number' => 1, 'animation_duration_seconds' => 15, 'sort_order' => Scene::max('sort_order') + 1]),
            'isEdit' => false,
        ]);
    }

    public function store(SceneRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['novel_id'] = $data['novel_id'] ?? Novel::query()->value('id');
        $data['sort_order'] = $data['sort_order'] ?? (Scene::max('sort_order') + 1);

        Scene::create($data);

        return redirect()->route('admin.scenes.index')->with('status', 'Adegan baru berhasil ditambahkan.');
    }

    public function edit(Scene $scene): View
    {
        return view('admin.scenes.form', [
            'scene' => $scene,
            'isEdit' => true,
        ]);
    }

    public function update(SceneRequest $request, Scene $scene): RedirectResponse
    {
        $data = $request->validated();
        $data['novel_id'] = $data['novel_id'] ?? $scene->novel_id;

        $scene->update($data);

        return redirect()->route('admin.scenes.index')->with('status', 'Adegan berhasil diperbarui.');
    }

    public function destroy(Scene $scene): RedirectResponse
    {
        $scene->delete();

        return redirect()->route('admin.scenes.index')->with('status', 'Adegan berhasil dihapus.');
    }
}
