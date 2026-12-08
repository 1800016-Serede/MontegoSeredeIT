<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Promotion;
use Carbon\Carbon;

class PromotionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $promotions = [
            [
                'code' => 'NEWUSER15',
                'title' => 'New users get 15% off!',
                'description' => 'Sign in for exclusive offers',
                'long_description' => 'Welcome to MilesTour! As a new user, enjoy 15% off your first hotel booking. This exclusive offer is available for first-time bookers only. Minimum booking of $50 required. Maximum discount of $100.',
                'button_text' => 'Sign In & Claim',
                'icon' => 'gift',
                'color' => 'primary',
                'discount_type' => 'percentage',
                'discount_value' => 15.00,
                'min_booking_amount' => 50.00,
                'max_discount_amount' => 100.00,
                'new_users_only' => true,
                'requires_login' => true,
                'usage_limit_per_user' => 1,
                'total_usage_limit' => null,
                'applicable_services' => ['hotels'],
                'valid_from' => Carbon::now(),
                'valid_until' => Carbon::now()->addMonths(6),
                'is_active' => true,
                'display_order' => 1,
            ],
            [
                'code' => 'HOTEL10',
                'title' => '10% off',
                'description' => 'Hotels & Homes',
                'long_description' => 'Get 10% off all hotel and vacation home bookings. Valid for any destination worldwide. No minimum booking required. Can be used multiple times!',
                'button_text' => 'Claim',
                'icon' => 'building',
                'color' => 'info',
                'discount_type' => 'percentage',
                'discount_value' => 10.00,
                'min_booking_amount' => null,
                'max_discount_amount' => 200.00,
                'new_users_only' => false,
                'requires_login' => true,
                'usage_limit_per_user' => 3,
                'total_usage_limit' => null,
                'applicable_services' => ['hotels'],
                'valid_from' => Carbon::now(),
                'valid_until' => Carbon::now()->addMonths(3),
                'is_active' => true,
                'display_order' => 2,
            ],
            [
                'code' => 'WEEKEND5',
                'title' => '5% off',
                'description' => 'Weekend Getaways',
                'long_description' => 'Plan your weekend escape and save 5% on any hotel booking. Perfect for short trips and weekend adventures. Valid for bookings with Friday, Saturday, or Sunday nights included.',
                'button_text' => 'Claim',
                'icon' => 'calendar',
                'color' => 'success',
                'discount_type' => 'percentage',
                'discount_value' => 5.00,
                'min_booking_amount' => 30.00,
                'max_discount_amount' => 50.00,
                'new_users_only' => false,
                'requires_login' => true,
                'usage_limit_per_user' => 5,
                'total_usage_limit' => null,
                'applicable_services' => ['hotels'],
                'valid_from' => Carbon::now(),
                'valid_until' => Carbon::now()->addMonths(3),
                'is_active' => true,
                'display_order' => 3,
            ],
            [
                'code' => 'EXPLORE5',
                'title' => '5% off',
                'description' => 'Attractions & Tours',
                'long_description' => 'Discover amazing attractions and tours with 5% off. From city tours to adventure activities, make the most of your travels with exclusive savings on experiences.',
                'button_text' => 'Claim',
                'icon' => 'map',
                'color' => 'warning',
                'discount_type' => 'percentage',
                'discount_value' => 5.00,
                'min_booking_amount' => 20.00,
                'max_discount_amount' => 30.00,
                'new_users_only' => false,
                'requires_login' => true,
                'usage_limit_per_user' => 5,
                'total_usage_limit' => null,
                'applicable_services' => ['tours', 'attractions'],
                'valid_from' => Carbon::now(),
                'valid_until' => Carbon::now()->addMonths(3),
                'is_active' => true,
                'display_order' => 4,
            ],
        ];

        foreach ($promotions as $promoData) {
            Promotion::updateOrCreate(
                ['code' => $promoData['code']],
                $promoData
            );
        }

        $this->command->info('Created ' . count($promotions) . ' promotions successfully!');
    }
}
