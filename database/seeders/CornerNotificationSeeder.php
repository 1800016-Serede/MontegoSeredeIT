<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CornerNotification;
use App\Models\CornerNotificationSetting;

class CornerNotificationSeeder extends Seeder
{
    /**
     * Seed corner notifications with sample data
     */
    public function run(): void
    {
        // Clear existing notifications
        CornerNotification::truncate();
        
        $notifications = [
            // Flash Deal Notifications
            [
                'name' => 'Weekend Safari Flash Deal',
                'type' => 'flash_deal',
                'title' => 'Flash Deal!',
                'text' => 'Save 25% on all Masai Mara Safari packages this weekend only!',
                'icon' => 'bolt',
                'discount' => '25% OFF',
                'cta_text' => 'Book Now',
                'cta_link' => '/tours?filter=safari',
                'display_duration' => 8000,
                'priority' => 90,
                'is_active' => true,
            ],
            [
                'name' => 'Last Minute Flight Deals',
                'type' => 'flash_deal',
                'title' => 'Limited Time Offer!',
                'text' => 'Incredible flight deals to Zanzibar starting from $199!',
                'icon' => 'plane',
                'discount' => 'FROM $199',
                'cta_text' => 'Search Flights',
                'cta_link' => '/flights',
                'display_duration' => 7000,
                'priority' => 85,
                'is_active' => true,
            ],
            [
                'name' => 'Beach Getaway Deal',
                'type' => 'flash_deal',
                'title' => 'Beach Escape Sale!',
                'text' => 'Diani Beach hotels at unbeatable prices - up to 40% off!',
                'icon' => 'umbrella-beach',
                'discount' => '40% OFF',
                'cta_text' => 'View Hotels',
                'cta_link' => '/hotels?location=diani-beach',
                'display_duration' => 7500,
                'priority' => 80,
                'is_active' => true,
            ],
            
            // Social Proof Notifications
            [
                'name' => 'Safari Booking Social Proof',
                'type' => 'social_proof',
                'title' => 'Recent Booking',
                'text' => 'Serengeti Safari Adventure - 5 Days',
                'icon' => 'user-check',
                'cta_text' => 'View Safari',
                'cta_link' => '/tours/serengeti-safari',
                'display_duration' => 6000,
                'priority' => 70,
                'is_active' => true,
            ],
            [
                'name' => 'Flight Booking Social Proof',
                'type' => 'social_proof',
                'title' => 'Recent Flight Booking',
                'text' => 'Nairobi → Mombasa - 2 passengers',
                'icon' => 'plane-departure',
                'display_duration' => 5500,
                'priority' => 65,
                'is_active' => true,
            ],
            
            // Promo Notifications
            [
                'name' => 'First Booking Discount',
                'type' => 'promo',
                'title' => 'Welcome Offer!',
                'text' => 'Get 10% off your first booking with MilesTour!',
                'icon' => 'gift',
                'promo_code' => 'WELCOME10',
                'cta_text' => 'Apply Code',
                'cta_link' => '/deals',
                'display_duration' => 8000,
                'priority' => 75,
                'is_active' => true,
            ],
            [
                'name' => 'Newsletter Signup Promo',
                'type' => 'promo',
                'title' => 'Exclusive Deals!',
                'text' => 'Subscribe to our newsletter and save 15% on your next trip!',
                'icon' => 'envelope',
                'promo_code' => 'SUBSCRIBE15',
                'cta_text' => 'Subscribe Now',
                'cta_link' => '#newsletter',
                'display_duration' => 7000,
                'priority' => 60,
                'is_active' => true,
            ],
            
            // Info Notifications
            [
                'name' => 'Free Cancellation Info',
                'type' => 'info',
                'title' => 'Did You Know?',
                'text' => 'Most of our bookings come with free cancellation up to 24 hours before!',
                'icon' => 'info-circle',
                'cta_text' => 'Learn More',
                'cta_link' => '/faq#cancellation',
                'display_duration' => 6500,
                'priority' => 50,
                'is_active' => true,
            ],
            [
                'name' => 'Price Match Guarantee',
                'type' => 'info',
                'title' => 'Price Promise',
                'text' => 'Found a lower price elsewhere? We\'ll match it plus give you 5% off!',
                'icon' => 'shield-check',
                'cta_text' => 'Price Match',
                'cta_link' => '/price-match',
                'display_duration' => 7000,
                'priority' => 55,
                'is_active' => true,
            ],
            [
                'name' => '24/7 Support Info',
                'type' => 'info',
                'title' => 'Here to Help!',
                'text' => 'Our travel experts are available 24/7 to assist with your booking.',
                'icon' => 'headset',
                'cta_text' => 'Contact Us',
                'cta_link' => '/contact',
                'display_duration' => 6000,
                'priority' => 45,
                'is_active' => true,
            ],
        ];

        foreach ($notifications as $notification) {
            CornerNotification::create($notification);
        }

        // Also ensure default settings exist
        CornerNotificationSetting::firstOrCreate(
            ['key' => 'enabled'],
            ['value' => 'true', 'type' => 'boolean']
        );
        CornerNotificationSetting::firstOrCreate(
            ['key' => 'display_interval'],
            ['value' => '45000', 'type' => 'integer']
        );
        CornerNotificationSetting::firstOrCreate(
            ['key' => 'initial_delay'],
            ['value' => '5000', 'type' => 'integer']
        );
        CornerNotificationSetting::firstOrCreate(
            ['key' => 'max_visible'],
            ['value' => '2', 'type' => 'integer']
        );
        CornerNotificationSetting::firstOrCreate(
            ['key' => 'display_duration'],
            ['value' => '6000', 'type' => 'integer']
        );
        CornerNotificationSetting::firstOrCreate(
            ['key' => 'social_proof_enabled'],
            ['value' => 'true', 'type' => 'boolean']
        );
        CornerNotificationSetting::firstOrCreate(
            ['key' => 'social_proof_names'],
            ['value' => json_encode(['John', 'Sarah', 'Mike', 'Emma', 'David', 'Lisa', 'James', 'Mary']), 'type' => 'json']
        );
        CornerNotificationSetting::firstOrCreate(
            ['key' => 'social_proof_locations'],
            ['value' => json_encode(['Nairobi', 'Mombasa', 'Dar es Salaam', 'Kampala', 'Kigali', 'Arusha']), 'type' => 'json']
        );
        CornerNotificationSetting::firstOrCreate(
            ['key' => 'social_proof_actions'],
            ['value' => json_encode(['just booked', 'is viewing', 'just purchased', 'reserved']), 'type' => 'json']
        );

        $this->command->info('Corner notifications seeded: ' . count($notifications) . ' notifications created');
    }
}
