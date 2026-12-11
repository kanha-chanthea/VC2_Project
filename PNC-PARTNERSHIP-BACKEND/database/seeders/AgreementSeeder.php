<?php

namespace Database\Seeders;

use App\Models\Agreement;
use App\Models\AgreementCategory;
use App\Models\Partner;
use App\Models\Industry;
use App\Models\OrganizationType;
use App\Models\PartnershipType;
use App\Models\AgreementType;
use App\Models\PartnerContact;
use App\Models\User;
use Illuminate\Database\Seeder;

class AgreementSeeder extends Seeder
{
    public function run(): void
    {
        $categories = AgreementCategory::pluck('id', 'category_name');
        $users = User::pluck('id');

        if ($users->isEmpty()) {
            $this->command->warn('Skipping AgreementSeeder: no users found. Run RoleAndPermissionSeeder first.');
            return;
        }

        $userId = $users->first();
        $statuses = ['Draft', 'Active', 'Expired', 'Expiring', 'Renewed', 'Terminated'];

        $partnerNames = [
            'Global Tech Solutions', 'Heritage Foundation', 'Summit Health Group',
            'Urban Dev Agency', 'Apex Financials', 'Nexus Ventures',
        ];

        // Get seeded reference data
        $orgTypes = OrganizationType::pluck('name')->toArray();
        $partnerTypes = PartnershipType::pluck('name')->toArray();
        $industries = Industry::pluck('name')->toArray();
        $agreementTypeLabels = AgreementType::pluck('name')->toArray();

        $partnerStatuses = ['active', 'active', 'active', 'inactive', 'active', 'inactive'];

        $partners = [];
        foreach ($partnerNames as $i => $name) {
            $partners[] = Partner::create([
                'user_id' => $users->random(),
                'partner_name' => $name,
                'industry' => $industries ? $industries[array_rand($industries)] : 'Technology',
                'organization_type' => $orgTypes ? $orgTypes[array_rand($orgTypes)] : 'Private Sector',
                'partnership_type' => $partnerTypes ? $partnerTypes[array_rand($partnerTypes)] : 'Strategic Partner',
                'status' => $partnerStatuses[$i] ?? 'active',
                'email' => strtolower(str_replace(' ', '.', $name)) . '@example.com',
                'phone' => '0' . rand(700000000, 99999999),
                'address' => fake()->address(),
                'website' => 'https://' . strtolower(str_replace(' ', '', $name)) . '.com',
            ]);
        }

        $contactNames = [
            ['full_name' => 'Sarah Jenkins', 'position' => 'Director'],
            ['full_name' => 'Michael Chen', 'position' => 'Manager'],
            ['full_name' => 'Alex Rodriguez', 'position' => 'Coordinator'],
            ['full_name' => 'Linda Park', 'position' => 'Officer'],
            ['full_name' => "Kevin O'Brien", 'position' => 'Executive'],
            ['full_name' => 'Rachel Green', 'position' => 'Assistant'],
        ];

        foreach ($partners as $i => $partner) {
            $contact = $contactNames[$i % count($contactNames)];
            PartnerContact::create([
                'partner_id' => $partner->id,
                'full_name' => $contact['full_name'],
                'position' => $contact['position'],
                'email' => strtolower(str_replace(' ', '.', $contact['full_name'])) . '@example.com',
                'phone' => '0' . rand(700000000, 99999999),
                'is_primary' => $i === 0,
                'status' => 'active',
            ]);
        }

        foreach ($statuses as $index => $status) {
            $category = $categories->values()->get($index % $categories->count());
            $partner = $partners[$index % count($partners)];
            $startDate = now()->subMonths(6);
            $endDate = match ($status) {
                'Expired' => now()->subDay(),
                'Terminated' => now()->subMonths(2),
                default => now()->addYear(),
            };

            Agreement::create([
                'partner_id' => $partner->id,
                'category_id' => $category,
                'agreement_code' => 'AGR-' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                'title' => $partner->partner_name,
                'agreement_type' => $agreementTypeLabels ? $agreementTypeLabels[array_rand($agreementTypeLabels)] : 'Partnership Agreement (MoU)',
                'start_date' => $startDate,
                'end_date' => $endDate,
                'description' => fake()->sentence(),
                'responsible_user_id' => $userId,
                'created_by' => $userId,
                'reporting_requirement' => 'Quarterly reports',
                'status' => $status,
            ]);
        }

        $this->command->info('Seeded ' . count($statuses) . ' sample agreements with different statuses (Draft, Active, Expired, Expiring, Renewed, Terminated).');
    }
}
