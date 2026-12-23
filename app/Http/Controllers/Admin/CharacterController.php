<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CharacterRequest;
use App\Models\Character;
use App\Models\Novel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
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
            'availableImages' => $this->getAvailableImages(),
            'isEdit' => false,
        ]);
    }

    public function store(CharacterRequest $request): RedirectResponse
    {
        $data = $this->prepareCharacterData($request);
        $data['novel_id'] = $data['novel_id'] ?? Novel::query()->value('id');
        $data['sort_order'] = $data['sort_order'] ?? (Character::max('sort_order') + 1);

        Character::create($data);

        return redirect()->route('admin.characters.index')->with('status', 'Karakter berhasil ditambahkan.');
    }

    public function edit(Character $character): View
    {
        return view('admin.characters.form', [
            'character' => $character,
            'availableImages' => $this->getAvailableImages(),
            'isEdit' => true,
        ]);
    }

    public function update(CharacterRequest $request, Character $character): RedirectResponse
    {
        $data = $this->prepareCharacterData($request, $character);
        $data['novel_id'] = $data['novel_id'] ?? $character->novel_id;

        $character->update($data);

        return redirect()->route('admin.characters.index')->with('status', 'Karakter berhasil diperbarui.');
    }

    public function destroy(Character $character): RedirectResponse
    {
        $character->delete();

        return redirect()->route('admin.characters.index')->with('status', 'Karakter berhasil dihapus.');
    }

    private function prepareCharacterData(CharacterRequest $request, ?Character $existing = null): array
    {
        $data = $request->safe()->except(['card_small_file', 'card_large_file']);

        $uploadDir = public_path('assets/characters');

        if ($request->hasFile('card_small_file')) {
            File::ensureDirectoryExists($uploadDir);
            $file = $request->file('card_small_file');
            $filename = Str::slug($request->string('name')) . '-kecil-' . time() . '.' . $file->extension();
            $file->move($uploadDir, $filename);
            $data['card_small_path'] = 'assets/characters/' . $filename;
        } elseif (! array_key_exists('card_small_path', $data) && $existing) {
            $data['card_small_path'] = $existing->card_small_path;
        }

        if ($request->hasFile('card_large_file')) {
            File::ensureDirectoryExists($uploadDir);
            $file = $request->file('card_large_file');
            $filename = Str::slug($request->string('name')) . '-besar-' . time() . '.' . $file->extension();
            $file->move($uploadDir, $filename);
            $data['card_large_path'] = 'assets/characters/' . $filename;
        } elseif (! array_key_exists('card_large_path', $data) && $existing) {
            $data['card_large_path'] = $existing->card_large_path;
        }

        return $data;
    }

    /**
     * @return array<int, string>
     */
    private function getAvailableImages(): array
    {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        $images = [];

        foreach (['assets', 'assets/characters'] as $dir) {
            $fullPath = public_path($dir);
            if (! File::isDirectory($fullPath)) {
                continue;
            }

            foreach (File::files($fullPath) as $file) {
                $ext = strtolower($file->getExtension());
                if (in_array($ext, $allowedExtensions, true)) {
                    $images[] = $dir . '/' . $file->getFilename();
                }
            }
        }

        sort($images);

        return $images;
    }
}
