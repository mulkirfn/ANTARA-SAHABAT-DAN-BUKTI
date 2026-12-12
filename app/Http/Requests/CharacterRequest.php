<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CharacterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'novel_id' => ['nullable', 'integer', 'exists:novels,id'],
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:100'],
            'trait_badge' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'accent_color' => ['required', 'in:indigo,amber,emerald,rose,violet,sky'],
            'card_small_path' => ['nullable', 'string', 'max:255'],
            'card_large_path' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
