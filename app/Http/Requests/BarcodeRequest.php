<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BarcodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $barcodeId = $this->route('barcode')?->id ?? $this->route('barcode');

        return [
            'scene_id' => ['required', 'integer', 'exists:scenes,id'],
            'code' => [
                'required',
                'string',
                'max:60',
                Rule::unique('barcodes', 'code')->ignore($barcodeId),
            ],
            'label' => ['required', 'string', 'max:255'],
            'ar_asset_name' => ['required', 'string', 'max:255'],
            'marker_image' => ['nullable', 'string', 'max:255'],
            'animation_type' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
