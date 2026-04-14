<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateHouseTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
            'min_sqft' => ['required', 'integer', 'min:200'],
            'max_sqft' => ['required', 'integer', 'gt:min_sqft', 'max:20000'],
            'default_rooms' => ['required', 'integer', 'min:1', 'max:10'],
            'default_bathrooms' => ['required', 'integer', 'min:1', 'max:10'],
            'floors' => ['required', 'integer', 'in:1,2'],
            'is_active' => ['boolean'],
        ];
    }
}
