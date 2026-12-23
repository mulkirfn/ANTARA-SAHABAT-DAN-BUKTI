<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'novel_id' => ['nullable', 'integer', 'exists:novels,id'],
            'reviewer_name' => ['required', 'string', 'max:120'],
            'reviewer_role' => ['nullable', 'string', 'max:100'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:5', 'max:1000'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
