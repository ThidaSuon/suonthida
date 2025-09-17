<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        Branch::create([
            'name' => 'Main Branch - Phnom Penh',
            'phone' => '023 111 222',
            'address' => '123 Preah Monivong Blvd, Phnom Penh'
        ]);

        Branch::create([
            'name' => 'Riverside Branch',
            'phone' => '023 333 444',
            'address' => '456 Sisowath Quay, Phnom Penh'
        ]);
    }
}