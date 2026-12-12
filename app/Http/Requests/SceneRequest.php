<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SceneRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $sceneId = $this->route('scene')?->id ?? $this->route('scene');

        return [
            'novel_id' => ['nullable', 'integer', 'exists:novels,id'],
            'chapter_number' => ['required', 'integer', 'min:1', 'max:100'],
            'scene_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('scenes', 'scene_code')->ignore($sceneId),
            ],
            'title' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'dialogue_excerpt' => ['required', 'string'],
            'story_summary' => ['required', 'string'],
            'animation_title' => ['required', 'string', 'max:255'],
            'animation_duration_seconds' => ['required', 'integer', 'min:1', 'max:600'],
            'evidence_image' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
