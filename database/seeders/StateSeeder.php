<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\State;
use Illuminate\Database\Seeder;

final class StateSeeder extends Seeder
{
    public function run(): void
    {
        $states = [
            ['name' => 'Kelantan', 'code' => 'KN'],
            ['name' => 'Terengganu', 'code' => 'TG'],
            ['name' => 'Pahang', 'code' => 'PH'],
        ];

        foreach ($states as $state) {
            State::updateOrCreate(['code' => $state['code']], $state);
        }
    }
}
