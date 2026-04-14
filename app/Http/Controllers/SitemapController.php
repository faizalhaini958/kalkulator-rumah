<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\ContractorStatus;
use App\Models\Contractor;
use App\Models\HouseType;
use Illuminate\Http\Response;

final class SitemapController extends Controller
{
    public function index(): Response
    {
        $houseTypes = HouseType::where('is_active', true)->get();
        $contractors = Contractor::where('status', ContractorStatus::Approved)->get();

        $content = view('sitemap', [
            'houseTypes' => $houseTypes,
            'contractors' => $contractors,
        ])->render();

        return response($content, 200, [
            'Content-Type' => 'application/xml',
        ]);
    }
}
