<?php

namespace Database\Seeders;

use App\Models\EsimDestination;
use Illuminate\Database\Seeder;

class EsimDestinationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Countries
        $countries = [
            ['name' => 'Thailand', 'country_code' => 'TH', 'price_per_day' => 1.52, 'display_order' => 1],
            ['name' => 'United Arab Emirates', 'country_code' => 'AE', 'price_per_day' => 3.04, 'display_order' => 2],
            ['name' => 'China', 'country_code' => 'CN', 'price_per_day' => 2.24, 'display_order' => 3],
            ['name' => 'United States', 'country_code' => 'US', 'price_per_day' => 1.72, 'display_order' => 4],
            ['name' => 'Mexico', 'country_code' => 'MX', 'price_per_day' => 2.16, 'display_order' => 5],
            ['name' => 'Japan', 'country_code' => 'JP', 'price_per_day' => 2.20, 'display_order' => 6],
            ['name' => 'Germany', 'country_code' => 'DE', 'price_per_day' => 1.88, 'display_order' => 7],
            ['name' => 'Egypt', 'country_code' => 'EG', 'price_per_day' => 2.32, 'display_order' => 8],
            ['name' => 'Turkey', 'country_code' => 'TR', 'price_per_day' => 1.88, 'display_order' => 9],
            ['name' => 'United Kingdom', 'country_code' => 'GB', 'price_per_day' => 1.88, 'display_order' => 10],
        ];

        foreach ($countries as $country) {
            EsimDestination::firstOrCreate(
                ['country_code' => $country['country_code'], 'type' => 'country'],
                array_merge($country, ['type' => 'country', 'currency' => 'USD', 'is_active' => true])
            );
        }

        // Regions
        $regions = [
            ['name' => 'Europe', 'coverage_info' => '40+ countries', 'countries_count' => 40, 'price_per_day' => 2.50, 'display_order' => 1],
            ['name' => 'Asia', 'coverage_info' => '30+ countries', 'countries_count' => 30, 'price_per_day' => 2.00, 'display_order' => 2],
            ['name' => 'Africa', 'coverage_info' => '25+ countries', 'countries_count' => 25, 'price_per_day' => 3.00, 'display_order' => 3],
            ['name' => 'Americas', 'coverage_info' => '20+ countries', 'countries_count' => 20, 'price_per_day' => 2.50, 'display_order' => 4],
        ];

        foreach ($regions as $region) {
            EsimDestination::firstOrCreate(
                ['name' => $region['name'], 'type' => 'region'],
                array_merge($region, ['type' => 'region', 'currency' => 'USD', 'is_active' => true])
            );
        }

        // Global
        EsimDestination::firstOrCreate(
            ['type' => 'global'],
            [
                'name' => 'Global',
                'type' => 'global',
                'coverage_info' => '200+ countries worldwide',
                'countries_count' => 200,
                'price_per_day' => 5.99,
                'currency' => 'USD',
                'display_order' => 1,
                'is_active' => true,
            ]
        );
    }
}
