<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CharacterRequest;
use App\Models\Character;
use App\Models\Novel;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CharacterController extends Controller
{
    public function index(): View
    {
        $characters = Character::orderBy('sort_order')->get();

        return view('admin.characters.index', compact('characters'));
    }

    public function create(): View
    {
        return view('admin.characters.form', [
            'character' => new Character(['accent_color' => 'indigo', 'sort_order' => Character::max('sort_order') + 1]),
            'isEdit' => false,
        ]);
    }

    public function store(CharacterRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['novel_id'] = $data['novel_id'] ?? Novel::query()->value('id');
        $data['sort_order'] = $data['sort_order'] ?? (Character::max('sort_order') + 1);

        Character::create($data);

        return redirect()->route('admin.characters.index')->with('status', 'Karakter berhasil ditambahkan.');
    }

    public function edit(Character $character): View
    {
        return view('admin.characters.form', [
            'character' => $character,
            'isEdit' => true,
        ]);
    }

    public function update(CharacterRequest $request, Character $character): RedirectResponse
    {
        $data = $request->validated();
        $data['novel_id'] = $data['novel_id'] ?? $character->novel_id;

        $character->update($data);

        return redirect()->route('admin.characters.index')->with('status', 'Karakter berhasil diperbarui.');
    }

    public function destroy(Character $character): RedirectResponse
    {
        $character->delete();

        return redirect()->route('admin.characters.index')->with('status', 'Karakter berhasil dihapus.');
    }
}
