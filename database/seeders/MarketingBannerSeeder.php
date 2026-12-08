<?php

namespace Database\Seeders;

use App\Models\MarketingBanner;
use Illuminate\Database\Seeder;

class MarketingBannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Seeds a sample marketing banner for the homepage
     */
    public function run(): void
    {
        MarketingBanner::updateOrCreate(
            ['name' => 'Mobile App Promo'],
            [
                'title' => 'Your all-in-one travel app',
                'subtitle' => 'Book flights, hotels, and experiences all in one place. Download now for exclusive mobile-only deals.',
                'feature_tags' => ['App-only Deals', 'Easy Trip Planning', '24/7 Support'],
                'stats' => [
                    ['value' => '1.8M+', 'label' => 'Daily users'],
                    ['value' => '150K+', 'label' => 'Daily downloads'],
                    ['value' => '4.7', 'label' => 'Rating'],
                ],
                'qr_code_text' => 'Scan the QR code to download the app',
                'app_store_url' => 'https://apps.apple.com',
                'google_play_url' => 'https://play.google.com',
                'is_active' => true,
                'display_order' => 1,
            ]
        );

        $this->command->info('Seeded sample marketing banner.');
        $this->command->info('Upload images via Admin > Marketing Banners');
    }
}
