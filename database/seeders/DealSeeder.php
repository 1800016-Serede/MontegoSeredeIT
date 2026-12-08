<?php

namespace Database\Seeders;

use App\Models\Deal;
use Illuminate\Database\Seeder;

class DealSeeder extends Seeder
{
  public function run(): void
  {
    // Reset deals table so seeding stays idempotent in local/dev
    Deal::truncate();

    $deals = [
      [
        'destination' => 'Dar es Salaam',
        'country' => 'Tanzania',
        'from_location' => 'Nairobi',
        'from_code' => 'NBO',
        'to_code' => 'DAR',
        'price' => 365,
        'currency' => 'USD',
        // Public demo image
        'image' => 'https://images.unsplash.com/photo-1518684079-3c830dcef090?q=80&w=800&auto=format&fit=crop',
        'url' => '/deals/dar-es-salaam',
        'is_featured' => true,
        'is_active' => true,
      ],
      [
        'destination' => 'Arusha',
        'country' => 'Tanzania',
        'from_location' => 'Nairobi',
        'from_code' => 'NBO',
        'to_code' => 'JRO',
        'price' => 499,
        'currency' => 'USD',
        'image' => 'https://images.unsplash.com/photo-1543340713-1bf75c5c6796?q=80&w=800&auto=format&fit=crop',
        'url' => '/deals/arusha',
        'is_featured' => true,
        'is_active' => true,
      ],
      [
        'destination' => 'Dubai',
        'country' => 'United Arab Emirates',
        'from_location' => 'Nairobi',
        'from_code' => 'NBO',
        'to_code' => 'DXB',
        'price' => 412,
        'currency' => 'USD',
        'image' => 'https://images.unsplash.com/photo-1536745511564-a5fa6e596c47?q=80&w=800&auto=format&fit=crop',
        'url' => '/deals/dubai',
        'is_featured' => true,
        'is_active' => true,
      ],
      [
        'destination' => 'Paris',
        'country' => 'France',
        'from_location' => 'Nairobi',
        'from_code' => 'NBO',
        'to_code' => 'CDG',
        'price' => 789,
        'currency' => 'USD',
        'image' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?q=80&w=800&auto=format&fit=crop',
        'url' => '/deals/paris',
        'is_featured' => true,
        'is_active' => true,
      ],
      [
        'destination' => 'London',
        'country' => 'United Kingdom',
        'from_location' => 'Nairobi',
        'from_code' => 'NBO',
        'to_code' => 'LHR',
        'price' => 718,
        'currency' => 'USD',
        'image' => 'https://images.unsplash.com/photo-1521292270410-a8c53642e9d0?q=80&w=800&auto=format&fit=crop',
        'url' => '/deals/london',
        'is_featured' => true,
        'is_active' => true,
      ],
      [
        'destination' => 'Victoria',
        'country' => 'Seychelles',
        'from_location' => 'Nairobi',
        'from_code' => 'NBO',
        'to_code' => 'SEZ',
        'price' => 700,
        'currency' => 'USD',
        'image' => 'https://images.unsplash.com/photo-1559827291-72ee739d0d9a?q=80&w=800&auto=format&fit=crop',
        'url' => '/deals/victoria',
        'is_featured' => true,
        'is_active' => true,
      ],
      [
        'destination' => 'Frankfurt am Main',
        'country' => 'Germany',
        'from_location' => 'Mombasa',
        'from_code' => 'MBA',
        'to_code' => 'FRA',
        'price' => 949,
        'currency' => 'USD',
        'image' => 'https://images.unsplash.com/photo-1534448412218-ffafadc25704?q=80&w=800&auto=format&fit=crop',
        'url' => '/deals/frankfurt',
        'is_featured' => true,
        'is_active' => true,
      ],
      [
        'destination' => 'Entebbe',
        'country' => 'Uganda',
        'from_location' => 'Nairobi',
        'from_code' => 'NBO',
        'to_code' => 'EBB',
        'price' => 383,
        'currency' => 'USD',
        'image' => 'https://images.unsplash.com/photo-1722193305976-f40790132402?q=80&w=800&auto=format&fit=crop',
        'url' => '/deals/entebbe',
        'is_featured' => true,
        'is_active' => true,
      ],
      [
        'destination' => 'Ukunda',
        'country' => 'Kenya',
        'from_location' => 'Nairobi',
        'from_code' => 'WIL',
        'to_code' => 'UKA',
        'price' => 244,
        'currency' => 'USD',
        'image' => 'https://images.unsplash.com/photo-1551633011-49b51a3a1229?q=80&w=800&auto=format&fit=crop',
        'url' => '/deals/ukunda',
        'is_featured' => true,
        'is_active' => true,
      ],
      [
        'destination' => 'New York',
        'country' => 'United States of America',
        'from_location' => 'Nairobi',
        'from_code' => 'NBO',
        'to_code' => 'JFK',
        'price' => 936,
        'currency' => 'USD',
        'image' => 'https://images.unsplash.com/photo-1431540015161-0bf868a2d407?q=80&w=800&auto=format&fit=crop',
        'url' => '/deals/new-york',
        'is_featured' => true,
        'is_active' => true,
      ],
    ];

    foreach ($deals as $deal) {
      Deal::create($deal);
    }
  }
}