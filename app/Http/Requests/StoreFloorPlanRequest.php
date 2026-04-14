<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class StoreFloorPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'variant_name' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image', 'mimes:jpeg,png,svg,webp', 'max:5120'],
            'sqft_min' => ['nullable', 'integer', 'min:0'],
            'sqft_max' => ['nullable', 'integer', 'gte:sqft_min'],
            'is_default' => ['boolean'],
            'rooms' => ['nullable', 'array'],
            'rooms.*.label' => ['required_with:rooms', 'string', 'max:100'],
            'rooms.*.sqft' => ['required_with:rooms', 'numeric', 'min:0'],
        ];
    }
}
