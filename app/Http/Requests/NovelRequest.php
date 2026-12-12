<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NovelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'genre' => ['required', 'string', 'max:100'],
            'synopsis' => ['required', 'string'],
            'prologue' => ['required', 'string'],
            'ar_app_name' => ['required', 'string', 'max:100'],
            'ar_app_version' => ['required', 'string', 'max:50'],
            'ar_app_url' => ['nullable', 'string', 'max:255'],
            'total_chapters' => ['required', 'integer', 'min:1', 'max:200'],
        ];
    }
}
