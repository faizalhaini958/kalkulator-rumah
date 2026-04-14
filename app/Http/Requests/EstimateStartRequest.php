<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class EstimateStartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'built_up_sqft' => ['required', 'integer', 'min:400', 'max:10000'],
            'floors' => ['required', 'integer', 'in:1,2'],
            'state_id' => ['required', 'integer', 'exists:states,id'],
            'lot_width' => ['nullable', 'numeric', 'min:10', 'max:500'],
            'lot_depth' => ['nullable', 'numeric', 'min:10', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'built_up_sqft.required' => 'Sila masukkan keluasan binaan.',
            'built_up_sqft.min' => 'Keluasan minimum ialah 400 kaki persegi.',
            'built_up_sqft.max' => 'Keluasan maksimum ialah 10,000 kaki persegi.',
            'floors.required' => 'Sila pilih bilangan tingkat.',
            'floors.in' => 'Bilangan tingkat mestilah 1 atau 2.',
            'state_id.required' => 'Sila pilih negeri.',
            'state_id.exists' => 'Negeri yang dipilih tidak sah.',
        ];
    }
}
