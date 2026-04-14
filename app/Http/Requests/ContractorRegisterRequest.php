<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContractorRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:255'],
            'registration_no' => ['nullable', 'string', 'max:100'],
            'phone' => ['required', 'string', 'regex:/^01\d{8,9}$/'],
            'whatsapp' => ['nullable', 'string', 'regex:/^01\d{8,9}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'state_id' => ['required', 'integer', 'exists:states,id'],
            'district' => ['required', 'string', 'max:255'],
            'postcode' => ['required', 'string', 'regex:/^\d{5}$/'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png', 'max:2048'],
            'specializations' => ['nullable', 'array'],
            'specializations.*' => ['in:banglo,teres,semi-d,rumah-kampung,kontena'],
            'terms' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'company_name.required' => 'Nama syarikat diperlukan.',
            'company_name.max' => 'Nama syarikat terlalu panjang.',
            'phone.required' => 'Nombor telefon diperlukan.',
            'phone.regex' => 'Nombor telefon tidak sah. Format: 01XXXXXXXXX',
            'whatsapp.regex' => 'Nombor WhatsApp tidak sah. Format: 01XXXXXXXXX',
            'email.email' => 'Alamat emel tidak sah.',
            'state_id.required' => 'Sila pilih negeri.',
            'state_id.exists' => 'Negeri tidak sah.',
            'district.required' => 'Daerah diperlukan.',
            'postcode.required' => 'Poskod diperlukan.',
            'postcode.regex' => 'Poskod mestilah 5 digit.',
            'bio.max' => 'Biodata terlalu panjang (maksimum 1000 aksara).',
            'logo.image' => 'Logo mestilah imej.',
            'logo.mimes' => 'Logo mestilah format JPEG atau PNG.',
            'logo.max' => 'Saiz logo maksimum 2MB.',
            'specializations.*.in' => 'Pengkhususan tidak sah.',
            'terms.accepted' => 'Anda mesti bersetuju dengan syarat & terma.',
        ];
    }
}
