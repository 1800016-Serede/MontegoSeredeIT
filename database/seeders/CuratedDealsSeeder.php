<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Deal;

class CuratedDealsSeeder extends Seeder
{
    /**
     * Curated high-quality images for each destination
     * These are verified Unsplash images that accurately represent each location
     * EVERY destination has a UNIQUE image - no duplicates
     */
    private array $curatedImages = [
        // Kenya Domestic - Authentic Kenyan destinations
        'Mombasa' => 'https://images.unsplash.com/photo-1596005554384-d293674c91d7?w=800&q=80', // Mombasa beach/fort
        'Ukunda (Diani Beach)' => 'https://images.unsplash.com/photo-1590523741831-ab7e8b8f9c7f?w=800&q=80', // White sand beach
        'Malindi' => 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?w=800&q=80', // Coastal Kenya
        'Lamu' => 'https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=800&q=80', // Dhow boats
        'Kisumu' => 'https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?w=800&q=80', // Lake Victoria
        'Eldoret' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=800&q=80', // Kenya highlands
        'Masai Mara' => 'https://images.unsplash.com/photo-1547970810-dc1eac37d174?w=800&q=80', // Safari wildlife
        'Amboseli' => 'https://images.unsplash.com/photo-1535941339077-2dd1c7963098?w=800&q=80', // Elephants with Kilimanjaro
        'Nairobi' => 'https://images.unsplash.com/photo-1611348524140-53c9a25263d6?w=800&q=80', // Nairobi skyline
        
        // East Africa - Unique images per destination
        'Zanzibar' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=800&q=80', // Stone Town doors
        'Dar es Salaam' => 'https://images.unsplash.com/photo-1489392191049-fc10c97e64b6?w=800&q=80', // Tanzania coast
        'Kilimanjaro' => 'https://images.unsplash.com/photo-1609198092458-38a293c7ac4b?w=800&q=80', // Mount Kilimanjaro
        'Entebbe' => 'https://images.unsplash.com/photo-1518709766631-a6a7f45921c3?w=800&q=80', // Uganda gorillas/wildlife
        'Kigali' => 'https://images.unsplash.com/photo-1614531341773-3bff8b7cb3fc?w=800&q=80', // Clean Kigali city
        'Bujumbura' => 'https://images.unsplash.com/photo-1504214208698-ea1916a2195a?w=800&q=80', // Lake Tanganyika
        'Addis Ababa' => 'https://images.unsplash.com/photo-1524492412937-b28074a5d7da?w=800&q=80', // Ethiopian Orthodox Church/Addis
        'Mogadishu' => 'https://images.unsplash.com/photo-1528277342758-f1d7613953a2?w=800&q=80', // Somali coast
        
        // West Africa - Each country unique
        'Lagos' => 'https://images.unsplash.com/photo-1618828665011-0abd973f7bb8?w=800&q=80', // Lagos skyline
        'Accra' => 'https://images.unsplash.com/photo-1567359781514-3b964e2b04d6?w=800&q=80', // Ghana city
        'Dakar' => 'https://images.unsplash.com/photo-1591122947157-26bad3a117d2?w=800&q=80', // Senegal monument
        'Abidjan' => 'https://images.unsplash.com/photo-1589308078059-be1415eab4c3?w=800&q=80', // Ivory Coast
        'Casablanca' => 'https://images.unsplash.com/photo-1569383746724-6f1b882b8f46?w=800&q=80', // Hassan II mosque
        
        // Southern Africa - Unique iconic images
        'Cape Town' => 'https://images.unsplash.com/photo-1580060839134-75a5edca2e99?w=800&q=80', // Table Mountain
        'Johannesburg' => 'https://images.unsplash.com/photo-1577948000111-9c970dfe3743?w=800&q=80', // Joburg skyline
        'Victoria Falls' => 'https://images.unsplash.com/photo-1568134746867-cfe7201c0f1f?w=800&q=80', // The falls
        'Livingstone' => 'https://images.unsplash.com/photo-1544985361-b420d7a77043?w=800&q=80', // Zambia safari
        'Windhoek' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=800&q=80', // Namibia desert
        'Gaborone' => 'https://images.unsplash.com/photo-1523805009345-7448845a9e53?w=800&q=80', // Botswana
        'Mauritius' => 'https://images.unsplash.com/photo-1589979481223-deb893043163?w=800&q=80', // Mauritius beach
        
        // Middle East - Iconic landmarks
        'Dubai' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=800&q=80', // Burj Khalifa
        'Abu Dhabi' => 'https://images.unsplash.com/photo-1512632578888-169bbbc64f33?w=800&q=80', // Grand Mosque
        'Doha' => 'https://images.unsplash.com/photo-1559564484-e48b3e040ff4?w=800&q=80', // Qatar skyline
        'Cairo' => 'https://images.unsplash.com/photo-1572252009286-268acec5ca0a?w=800&q=80', // Pyramids
        'Muscat' => 'https://images.unsplash.com/photo-1578922746465-3a80a228f223?w=800&q=80', // Oman mosque
        'Riyadh' => 'https://images.unsplash.com/photo-1586724237569-f3d0c1dee8c6?w=800&q=80', // Saudi capital
        'Tel Aviv' => 'https://images.unsplash.com/photo-1544967082-d9d25d867d66?w=800&q=80', // Tel Aviv beach
        'Istanbul' => 'https://images.unsplash.com/photo-1541432901042-2d8bd64b4a9b?w=800&q=80', // Blue Mosque
        
        // Europe - Famous landmarks
        'London' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=800&q=80', // Big Ben/Tower Bridge
        'Paris' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=800&q=80', // Eiffel Tower
        'Amsterdam' => 'https://images.unsplash.com/photo-1534351590666-13e3e96b5017?w=800&q=80', // Canals
        'Rome' => 'https://images.unsplash.com/photo-1552832230-c0197dd311b5?w=800&q=80', // Colosseum
        'Barcelona' => 'https://images.unsplash.com/photo-1583422409516-2895a77efded?w=800&q=80', // Sagrada Familia
        'Frankfurt' => 'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?w=800&q=80', // Frankfurt skyline
        'Zurich' => 'https://images.unsplash.com/photo-1515488764276-beab7607c1e6?w=800&q=80', // Swiss Alps lake
        'Athens' => 'https://images.unsplash.com/photo-1555993539-1732b0258235?w=800&q=80', // Acropolis
        
        // Americas - Iconic cities
        'New York' => 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?w=800&q=80', // NYC skyline
        'Los Angeles' => 'https://images.unsplash.com/photo-1534190760961-74e8c1c5c3da?w=800&q=80', // Hollywood/LA
        'Miami' => 'https://images.unsplash.com/photo-1533106497176-45ae19e68ba2?w=800&q=80', // Miami Beach
        'Toronto' => 'https://images.unsplash.com/photo-1517090504586-fde19ea6066f?w=800&q=80', // CN Tower
        'São Paulo' => 'https://images.unsplash.com/photo-1547212371-eb5e6a4b590c?w=800&q=80', // Brazil city
        'Mexico City' => 'https://images.unsplash.com/photo-1518659526054-190340b32735?w=800&q=80', // Mexican culture
        
        // Asia Pacific - Diverse destinations
        'Bangkok' => 'https://images.unsplash.com/photo-1508009603885-50cf7c8dd0d5?w=800&q=80', // Thai temples
        'Singapore' => 'https://images.unsplash.com/photo-1525625293386-3f8f99389edd?w=800&q=80', // Marina Bay
        'Hong Kong' => 'https://images.unsplash.com/photo-1536599018102-9f803c140fc1?w=800&q=80', // HK skyline
        'Mumbai' => 'https://images.unsplash.com/photo-1566552881560-0be862a7c445?w=800&q=80', // Gateway of India
        'Delhi' => 'https://images.unsplash.com/photo-1587474260584-136574528ed5?w=800&q=80', // India Gate
        'Kuala Lumpur' => 'https://images.unsplash.com/photo-1596422846543-75c6fc197f07?w=800&q=80', // Petronas Towers
        'Tokyo' => 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?w=800&q=80', // Tokyo Tower
        'Sydney' => 'https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9?w=800&q=80', // Opera House
        'Bali' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=800&q=80', // Bali temples
        'Maldives' => 'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?w=800&q=80', // Overwater villas
        
        // Global Featured - Premium destinations
        'Seychelles' => 'https://images.unsplash.com/photo-1586500036706-41963de24d8b?w=800&q=80', // Seychelles granite
        'Marrakech' => 'https://images.unsplash.com/photo-1597212618440-806262de4f6b?w=800&q=80', // Moroccan medina
        'Santorini' => 'https://images.unsplash.com/photo-1613395877344-13d4a8e0d49e?w=800&q=80', // Blue domes
    ];

    public function run(): void
    {
        $this->command->info('Seeding worldwide deals with curated images...');
        
        Deal::truncate();
        
        $deals = $this->getAllDeals();
        
        foreach ($deals as $deal) {
            Deal::create($deal);
        }
        
        $this->command->info('Seeded ' . count($deals) . ' worldwide deals with curated images.');
    }

    private function getAllDeals(): array
    {
        return array_merge(
            $this->getKenyaDomesticDeals(),
            $this->getEastAfricaDeals(),
            $this->getWestAfricaDeals(),
            $this->getSouthernAfricaDeals(),
            $this->getMENADeals(),
            $this->getEuropeDeals(),
            $this->getAmericasDeals(),
            $this->getAsiaPacificDeals(),
            $this->getGlobalFeaturedDeals()
        );
    }

    private function getKenyaDomesticDeals(): array
    {
        $region = 'east_africa';
        return [
            $this->deal('Mombasa', 'Kenya', 'Nairobi', 'NBO', 'MBA', $region, 85, 1, true),
            $this->deal('Ukunda (Diani Beach)', 'Kenya', 'Nairobi', 'WIL', 'UKA', $region, 120, 2, true),
            $this->deal('Malindi', 'Kenya', 'Nairobi', 'WIL', 'MYD', $region, 135, 3, true),
            $this->deal('Lamu', 'Kenya', 'Nairobi', 'WIL', 'LAU', $region, 180, 4, true),
            $this->deal('Kisumu', 'Kenya', 'Nairobi', 'NBO', 'KIS', $region, 95, 5, true),
            $this->deal('Eldoret', 'Kenya', 'Nairobi', 'NBO', 'EDL', $region, 90, 6, true),
            $this->deal('Masai Mara', 'Kenya', 'Nairobi', 'WIL', 'MRE', $region, 250, 7, true),
            $this->deal('Amboseli', 'Kenya', 'Nairobi', 'WIL', 'ASV', $region, 220, 8, true),
            $this->deal('Nairobi', 'Kenya', 'Mombasa', 'MBA', 'NBO', $region, 85, 9, true),
            // Note: Removed duplicate Lamu-from-Mombasa as it's essentially same destination
        ];
    }

    private function getEastAfricaDeals(): array
    {
        $region = 'east_africa';
        return [
            $this->deal('Zanzibar', 'Tanzania', 'Nairobi', 'NBO', 'ZNZ', $region, 180, 11, true, true),
            $this->deal('Dar es Salaam', 'Tanzania', 'Nairobi', 'NBO', 'DAR', $region, 150, 12, true),
            $this->deal('Kilimanjaro', 'Tanzania', 'Nairobi', 'NBO', 'JRO', $region, 160, 13, true),
            $this->deal('Entebbe', 'Uganda', 'Nairobi', 'NBO', 'EBB', $region, 140, 14, true),
            $this->deal('Kigali', 'Rwanda', 'Nairobi', 'NBO', 'KGL', $region, 165, 15, true),
            $this->deal('Bujumbura', 'Burundi', 'Nairobi', 'NBO', 'BJM', $region, 180, 16, false),
            $this->deal('Addis Ababa', 'Ethiopia', 'Nairobi', 'NBO', 'ADD', $region, 195, 17, true),
            $this->deal('Mogadishu', 'Somalia', 'Nairobi', 'NBO', 'MGQ', $region, 220, 18, false),
        ];
    }

    private function getWestAfricaDeals(): array
    {
        $region = 'west_africa';
        return [
            $this->deal('Lagos', 'Nigeria', 'Nairobi', 'NBO', 'LOS', $region, 380, 19, true, true),
            $this->deal('Accra', 'Ghana', 'Nairobi', 'NBO', 'ACC', $region, 350, 20, true),
            $this->deal('Dakar', 'Senegal', 'Nairobi', 'NBO', 'DSS', $region, 420, 21, true),
            $this->deal('Abidjan', 'Ivory Coast', 'Nairobi', 'NBO', 'ABJ', $region, 400, 22, true),
            $this->deal('Casablanca', 'Morocco', 'Nairobi', 'NBO', 'CMN', $region, 480, 23, true),
        ];
    }

    private function getSouthernAfricaDeals(): array
    {
        $region = 'southern_africa';
        return [
            $this->deal('Cape Town', 'South Africa', 'Nairobi', 'NBO', 'CPT', $region, 320, 24, true, true),
            $this->deal('Johannesburg', 'South Africa', 'Nairobi', 'NBO', 'JNB', $region, 280, 25, true),
            $this->deal('Victoria Falls', 'Zimbabwe', 'Nairobi', 'NBO', 'VFA', $region, 350, 26, true),
            $this->deal('Livingstone', 'Zambia', 'Nairobi', 'NBO', 'LVI', $region, 340, 27, true),
            $this->deal('Windhoek', 'Namibia', 'Nairobi', 'NBO', 'WDH', $region, 420, 28, true),
            $this->deal('Gaborone', 'Botswana', 'Nairobi', 'NBO', 'GBE', $region, 380, 29, false),
            $this->deal('Mauritius', 'Mauritius', 'Nairobi', 'NBO', 'MRU', $region, 450, 30, true, true),
        ];
    }

    private function getMENADeals(): array
    {
        $region = 'middle_east';
        return [
            $this->deal('Dubai', 'UAE', 'Nairobi', 'NBO', 'DXB', $region, 350, 31, true, true),
            $this->deal('Abu Dhabi', 'UAE', 'Nairobi', 'NBO', 'AUH', $region, 360, 32, true),
            $this->deal('Doha', 'Qatar', 'Nairobi', 'NBO', 'DOH', $region, 380, 33, true),
            $this->deal('Cairo', 'Egypt', 'Nairobi', 'NBO', 'CAI', $region, 320, 34, true, true),
            $this->deal('Muscat', 'Oman', 'Nairobi', 'NBO', 'MCT', $region, 340, 35, true),
            $this->deal('Riyadh', 'Saudi Arabia', 'Nairobi', 'NBO', 'RUH', $region, 400, 36, true),
            $this->deal('Tel Aviv', 'Israel', 'Nairobi', 'NBO', 'TLV', $region, 450, 37, true),
            $this->deal('Istanbul', 'Turkey', 'Nairobi', 'NBO', 'IST', $region, 420, 38, true, true),
        ];
    }

    private function getEuropeDeals(): array
    {
        $region = 'europe';
        return [
            $this->deal('London', 'United Kingdom', 'Nairobi', 'NBO', 'LHR', $region, 580, 39, true, true),
            $this->deal('Paris', 'France', 'Nairobi', 'NBO', 'CDG', $region, 550, 40, true, true),
            $this->deal('Amsterdam', 'Netherlands', 'Nairobi', 'NBO', 'AMS', $region, 520, 41, true),
            $this->deal('Rome', 'Italy', 'Nairobi', 'NBO', 'FCO', $region, 540, 42, true),
            $this->deal('Barcelona', 'Spain', 'Nairobi', 'NBO', 'BCN', $region, 530, 43, true),
            $this->deal('Frankfurt', 'Germany', 'Nairobi', 'NBO', 'FRA', $region, 500, 44, true),
            $this->deal('Zurich', 'Switzerland', 'Nairobi', 'NBO', 'ZRH', $region, 560, 45, true),
            $this->deal('Athens', 'Greece', 'Nairobi', 'NBO', 'ATH', $region, 480, 46, true),
        ];
    }

    private function getAmericasDeals(): array
    {
        $region = 'americas';
        return [
            $this->deal('New York', 'USA', 'Nairobi', 'NBO', 'JFK', $region, 850, 47, true, true),
            $this->deal('Los Angeles', 'USA', 'Nairobi', 'NBO', 'LAX', $region, 920, 48, true),
            $this->deal('Miami', 'USA', 'Nairobi', 'NBO', 'MIA', $region, 880, 49, true),
            $this->deal('Toronto', 'Canada', 'Nairobi', 'NBO', 'YYZ', $region, 890, 50, true),
            $this->deal('São Paulo', 'Brazil', 'Nairobi', 'NBO', 'GRU', $region, 780, 51, true),
            $this->deal('Mexico City', 'Mexico', 'Nairobi', 'NBO', 'MEX', $region, 950, 52, true),
        ];
    }

    private function getAsiaPacificDeals(): array
    {
        $region = 'asia_pacific';
        return [
            $this->deal('Bangkok', 'Thailand', 'Nairobi', 'NBO', 'BKK', $region, 480, 53, true, true),
            $this->deal('Singapore', 'Singapore', 'Nairobi', 'NBO', 'SIN', $region, 520, 54, true),
            $this->deal('Hong Kong', 'China', 'Nairobi', 'NBO', 'HKG', $region, 580, 55, true),
            $this->deal('Mumbai', 'India', 'Nairobi', 'NBO', 'BOM', $region, 380, 56, true, true),
            $this->deal('Delhi', 'India', 'Nairobi', 'NBO', 'DEL', $region, 390, 57, true),
            $this->deal('Kuala Lumpur', 'Malaysia', 'Nairobi', 'NBO', 'KUL', $region, 510, 58, true),
            $this->deal('Tokyo', 'Japan', 'Nairobi', 'NBO', 'NRT', $region, 750, 59, true),
            $this->deal('Sydney', 'Australia', 'Nairobi', 'NBO', 'SYD', $region, 980, 60, true, true),
            $this->deal('Bali', 'Indonesia', 'Nairobi', 'NBO', 'DPS', $region, 620, 61, true),
            $this->deal('Maldives', 'Maldives', 'Nairobi', 'NBO', 'MLE', $region, 550, 62, true, true),
        ];
    }

    private function getGlobalFeaturedDeals(): array
    {
        return [
            $this->deal('Seychelles', 'Seychelles', 'Nairobi', 'NBO', 'SEZ', 'global', 420, 63, true, true),
            $this->deal('Marrakech', 'Morocco', 'Nairobi', 'NBO', 'RAK', 'global', 450, 64, true, true),
            $this->deal('Santorini', 'Greece', 'Nairobi', 'NBO', 'JTR', 'global', 620, 65, true, true),
        ];
    }

    private function deal(
        string $destination,
        string $country,
        string $fromCity,
        string $fromCode,
        string $toCode,
        string $region,
        int $price,
        int $order,
        bool $featured = false,
        bool $globalFeatured = false
    ): array {
        // Get curated image for this destination
        $image = $this->curatedImages[$destination] ?? null;
        
        return [
            'destination' => $destination,
            'country' => $country,
            'from_location' => "from: {$fromCity} ({$fromCode})",
            'from_code' => $fromCode,
            'to_code' => $toCode,
            'geolocation_region' => $region,
            'origin_country' => $this->getCountryFromCode($fromCode),
            'dest_country' => $country,
            'price' => $price,
            'currency' => 'USD',
            'image' => $image, // Pre-assigned curated image
            'viator_image_url' => null,
            'is_active' => true,
            'is_featured' => $featured,
            'is_global_featured' => $globalFeatured,
            'display_order' => $order,
        ];
    }

    private function getCountryFromCode(string $code): string
    {
        $mapping = [
            'NBO' => 'Kenya',
            'WIL' => 'Kenya',
            'MBA' => 'Kenya',
            'JNB' => 'South Africa',
            'CPT' => 'South Africa',
            'LOS' => 'Nigeria',
            'ACC' => 'Ghana',
            'DXB' => 'UAE',
            'LHR' => 'United Kingdom',
            'CDG' => 'France',
            'JFK' => 'USA',
        ];
        
        return $mapping[$code] ?? 'Kenya';
    }
}
