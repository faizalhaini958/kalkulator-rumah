<?php

declare(strict_types=1);

namespace App\Actions\Contractor;

use App\Enums\ContractorStatus;
use App\Models\Contractor;
use Illuminate\Http\UploadedFile;

final class RegisterContractor
{
    public function execute(array $data): Contractor
    {
        $logoPath = null;
        if (isset($data['logo']) && $data['logo'] instanceof UploadedFile) {
            $logoPath = $data['logo']->store('contractors/logos', 'public');
        }

        return Contractor::create([
            'company_name' => $data['company_name'],
            'registration_no' => $data['registration_no'] ?? null,
            'phone' => $data['phone'],
            'whatsapp' => $data['whatsapp'] ?? null,
            'email' => $data['email'] ?? null,
            'state_id' => $data['state_id'],
            'district' => $data['district'],
            'postcode' => $data['postcode'],
            'bio' => $data['bio'] ?? null,
            'logo' => $logoPath,
            'specializations' => $data['specializations'] ?? [],
            'status' => ContractorStatus::Pending,
        ]);
    }
}
