<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class ReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Guest reviews allowed
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'reviewer_name' => ['required', 'string', 'max:100'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'reviewer_name.required' => 'Sila masukkan nama anda.',
            'reviewer_name.max' => 'Nama tidak boleh melebihi 100 aksara.',
            'rating.required' => 'Sila pilih penilaian.',
            'rating.min' => 'Penilaian minimum adalah 1 bintang.',
            'rating.max' => 'Penilaian maksimum adalah 5 bintang.',
            'comment.max' => 'Ulasan tidak boleh melebihi 500 aksara.',
        ];
    }
}
