<?php

namespace Database\Seeders;

use App\Models\AgreementCategory;
use Illuminate\Database\Seeder;

class AgreementCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Agreement Category',
            'Funding',
            'Employment',
            'Training & Capacity Building',
            'Education Support',
            'Industry Exposure',
            'Technology Support',
            'Strategic Partnership',
            'In-kind Support',
        ];

        foreach ($categories as $name) {
            AgreementCategory::firstOrCreate([
                'category_name' => $name,
            ]);
        }

        $this->command->info('Seeded ' . count($categories) . ' agreement categories.');
    }
}
