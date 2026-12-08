<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Seeds popular airline partners - logos should be uploaded via admin panel
     */
    public function run(): void
    {
        $partners = [
            ['name' => 'American Airlines', 'website_url' => 'https://www.aa.com', 'sort_order' => 1],
            ['name' => 'Delta Air Lines', 'website_url' => 'https://www.delta.com', 'sort_order' => 2],
            ['name' => 'United Airlines', 'website_url' => 'https://www.united.com', 'sort_order' => 3],
            ['name' => 'JetBlue Airways', 'website_url' => 'https://www.jetblue.com', 'sort_order' => 4],
            ['name' => 'Southwest Airlines', 'website_url' => 'https://www.southwest.com', 'sort_order' => 5],
            ['name' => 'Emirates', 'website_url' => 'https://www.emirates.com', 'sort_order' => 6],
            ['name' => 'Qatar Airways', 'website_url' => 'https://www.qatarairways.com', 'sort_order' => 7],
            ['name' => 'British Airways', 'website_url' => 'https://www.britishairways.com', 'sort_order' => 8],
            ['name' => 'Lufthansa', 'website_url' => 'https://www.lufthansa.com', 'sort_order' => 9],
            ['name' => 'Air France', 'website_url' => 'https://www.airfrance.com', 'sort_order' => 10],
            ['name' => 'KLM', 'website_url' => 'https://www.klm.com', 'sort_order' => 11],
            ['name' => 'Singapore Airlines', 'website_url' => 'https://www.singaporeair.com', 'sort_order' => 12],
            ['name' => 'Turkish Airlines', 'website_url' => 'https://www.turkishairlines.com', 'sort_order' => 13],
            ['name' => 'Etihad Airways', 'website_url' => 'https://www.etihad.com', 'sort_order' => 14],
            ['name' => 'Kenya Airways', 'website_url' => 'https://www.kenya-airways.com', 'sort_order' => 15],
            ['name' => 'Ethiopian Airlines', 'website_url' => 'https://www.ethiopianairlines.com', 'sort_order' => 16],
            ['name' => 'South African Airways', 'website_url' => 'https://www.flysaa.com', 'sort_order' => 17],
            ['name' => 'Air Canada', 'website_url' => 'https://www.aircanada.com', 'sort_order' => 18],
            ['name' => 'Qantas', 'website_url' => 'https://www.qantas.com', 'sort_order' => 19],
            ['name' => 'Cathay Pacific', 'website_url' => 'https://www.cathaypacific.com', 'sort_order' => 20],
        ];

        foreach ($partners as $partnerData) {
            Partner::updateOrCreate(
                ['name' => $partnerData['name']],
                [
                    'logo' => null, // Upload via admin panel
                    'website_url' => $partnerData['website_url'],
                    'is_active' => true,
                    'sort_order' => $partnerData['sort_order'],
                ]
            );
        }

        $this->command->info('Seeded ' . count($partners) . ' airline partners.');
        $this->command->info('Please upload logo images via Admin > Partner Airlines');
    }
}
