<?php

namespace Database\Seeders;

use App\Models\ActivityType;
use App\Models\AgreementType;
use App\Models\Industry;
use App\Models\OrganizationType;
use App\Models\PartnershipType;
use Illuminate\Database\Seeder;

class DefaultDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedOrganizationTypes();
        $this->seedPartnershipTypes();
        $this->seedIndustries();
        $this->seedAgreementTypes();
        $this->seedActivityTypes();

        $this->command->info('All reference data seeded successfully.');
    }

    private function seedOrganizationTypes(): void
    {
        $items = [
            'Private Sector',
            'NGO/INGO',
            'Government',
            'Development Partner',
            'Educational Institution',
            'Foundation',
            'Social Enterprise',
            'Media',
            'Professional Association/Network',
        ];

        foreach ($items as $i => $name) {
            OrganizationType::firstOrCreate(
                ['name' => $name],
                ['sort_order' => $i, 'is_active' => true]
            );
        }

        $this->command->info('Seeded ' . count($items) . ' organization types.');
    }

    private function seedPartnershipTypes(): void
    {
        $items = [
            'Strategic Partner',
            'Industry Partner',
            'Funding Partner',
            'Training Partner',
            'Recruitment Partner',
            'Technology Partner',
            'Academic Partner',
            'Service Partner',
            'Alumni Partner',
            'Volunteer Partner',
        ];

        foreach ($items as $i => $name) {
            PartnershipType::firstOrCreate(
                ['name' => $name],
                ['sort_order' => $i, 'is_active' => true]
            );
        }

        $this->command->info('Seeded ' . count($items) . ' partnership types.');
    }

    private function seedIndustries(): void
    {
        $items = [
            'IT & Technology',
            'Banking & Finance',
            'Insurance',
            'Telecommunications',
            'Education & TVET',
            'E-commerce',
            'Consulting',
            'Hospitality & Tourism',
            'F&B',
            'Manufacturing',
            'Logistics & Supply Chain',
            'Media & Communications',
            'Health & Healthcare',
            'Energy',
            'Legal Services',
            'Retail',
            'Digital Services',
            'Government & Public Sector',
            'Development & Humanitarian',
            'Agriculture',
            'Aviation',
            'Real Estate',
            'Professional Services',
        ];

        foreach ($items as $i => $name) {
            Industry::firstOrCreate(
                ['name' => $name],
                ['sort_order' => $i, 'is_active' => true]
            );
        }

        $this->command->info('Seeded ' . count($items) . ' industries.');
    }

    private function seedAgreementTypes(): void
    {
        $items = [
            'Partnership Agreement (MoU)',
            'Sponsorship Agreement',
            'In-kind Donation Agreement',
            'In cash Donation Agreement',
            'Grant Agreement',
            'Service Agreement',
            'Internship Agreement',
            'Recruitment Agreement',
            'Scholarship Agreement',
            'Training Agreement',
            'Consultancy Agreement',
            'Collaboration Agreement',
        ];

        foreach ($items as $i => $name) {
            AgreementType::firstOrCreate(
                ['name' => $name],
                ['sort_order' => $i, 'is_active' => true]
            );
        }

        $this->command->info('Seeded ' . count($items) . ' agreement types.');
    }

    private function seedActivityTypes(): void
    {
        $items = [
            'Internship',
            'Company Visit',
            'Career Talk',
            'Career Fair',
            'External Workshop',
            'Bootcamp',
            'Mock Interview',
            'Technical Training',
            'Mentorship Session',
            'Recruitment Event',
            'Networking Event',
            'Scholarship Award',
            'Student Competition/Hackathon',
            'Industry Project',
            'CSR Activity',
            'Graduation Event',
            'Proposal Development',
            'Volunteer Activity',
            'Alumni Sharing Session',
            'Donor Visit',
            'Job Placement Support',
        ];

        foreach ($items as $i => $name) {
            ActivityType::firstOrCreate(
                ['name' => $name],
                ['sort_order' => $i, 'is_active' => true]
            );
        }

        $this->command->info('Seeded ' . count($items) . ' activity types.');
    }
}
