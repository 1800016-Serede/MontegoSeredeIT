/**
 * Destination Data for Popular with Travellers Section
 * 
 * This file contains pre-defined destination data based on user regions/countries.
 * The data is used to show geolocation-based recommendations on the homepage.
 * 
 * Each entry has:
 * - name: Display text for the link
 * - destination: The destination/location to search for
 * - type: (optional) Property type filter (villa, airbnb, etc.)
 * - brand: (optional) Hotel brand filter
 * - name_filter: (optional) Hotel name filter
 * 
 * URLs are constructed dynamically in the render function using window.apiBase
 */

window.destinationData = {
    // Kenya
    'KE': {
        domestic: [
            { name: 'Nairobi hotels', destination: 'Nairobi' },
            { name: 'Mombasa hotels', destination: 'Mombasa' },
            { name: 'Kisumu hotels', destination: 'Kisumu' },
            { name: 'Nakuru hotels', destination: 'Nakuru' },
            { name: 'Eldoret hotels', destination: 'Eldoret' },
            { name: 'Malindi hotels', destination: 'Malindi' },
            { name: 'Lamu hotels', destination: 'Lamu' },
            { name: 'Diani hotels', destination: 'Diani' },
            { name: 'Nyali hotels', destination: 'Nyali' },
            { name: 'Watamu hotels', destination: 'Watamu' },
            { name: 'Naivasha hotels', destination: 'Naivasha' },
            { name: 'Nanyuki hotels', destination: 'Nanyuki' },
            { name: 'Kitale hotels', destination: 'Kitale' },
            { name: 'Thika hotels', destination: 'Thika' },
            { name: 'Machakos hotels', destination: 'Machakos' }
        ],
        international: [
            { name: 'Hotels in Dubai', destination: 'Dubai' },
            { name: 'Hotels in London', destination: 'London' },
            { name: 'Hotels in Johannesburg', destination: 'Johannesburg' },
            { name: 'Hotels in Cape Town', destination: 'Cape Town' },
            { name: 'Hotels in Zanzibar', destination: 'Zanzibar' },
            { name: 'Hotels in Kampala', destination: 'Kampala' },
            { name: 'Hotels in Dar es Salaam', destination: 'Dar es Salaam' },
            { name: 'Hotels in Kigali', destination: 'Kigali' },
            { name: 'Hotels in Addis Ababa', destination: 'Addis Ababa' },
            { name: 'Hotels in Mumbai', destination: 'Mumbai' },
            { name: 'Hotels in Bangkok', destination: 'Bangkok' },
            { name: 'Hotels in New York', destination: 'New York' },
            { name: 'Hotels in Paris', destination: 'Paris' },
            { name: 'Hotels in Amsterdam', destination: 'Amsterdam' },
            { name: 'Hotels in Istanbul', destination: 'Istanbul' }
        ],
        hotels: [
            { name: 'Serena Hotel Nairobi', destination: 'Nairobi', name_filter: 'Serena' },
            { name: 'Villa Rosa Kempinski', destination: 'Nairobi', name_filter: 'Kempinski' },
            { name: 'Sarova Stanley', destination: 'Nairobi', name_filter: 'Stanley' },
            { name: 'Tribe Hotel', destination: 'Nairobi', name_filter: 'Tribe' },
            { name: 'Hemingways Nairobi', destination: 'Nairobi', name_filter: 'Hemingways' },
            { name: 'Sarova Whitesands Mombasa', destination: 'Mombasa', name_filter: 'Whitesands' },
            { name: 'Diani Reef Resort', destination: 'Diani', name_filter: 'Reef' },
            { name: 'Leopard Beach Resort', destination: 'Diani', name_filter: 'Leopard' },
            { name: 'Serena Beach Hotel', destination: 'Mombasa', name_filter: 'Serena' },
            { name: 'Lake Naivasha Resort', destination: 'Naivasha', name_filter: 'Resort' }
        ],
        villas: [
            { name: 'Villas in Diani Beach', destination: 'Diani', type: 'villa' },
            { name: 'Villas in Malindi', destination: 'Malindi', type: 'villa' },
            { name: 'Villas in Watamu', destination: 'Watamu', type: 'villa' },
            { name: 'Villas in Karen', destination: 'Karen', type: 'villa' },
            { name: 'Villas in Lamu', destination: 'Lamu', type: 'villa' },
            { name: 'Villas in Naivasha', destination: 'Naivasha', type: 'villa' },
            { name: 'Villas in Nanyuki', destination: 'Nanyuki', type: 'villa' },
            { name: 'Beach Villas Mombasa', destination: 'Mombasa', type: 'villa' }
        ],
        airbnbs: [
            { name: 'Airbnbs in Nairobi', destination: 'Nairobi', type: 'airbnb' },
            { name: 'Airbnbs in Westlands', destination: 'Westlands', type: 'airbnb' },
            { name: 'Airbnbs in Kilimani', destination: 'Kilimani', type: 'airbnb' },
            { name: 'Airbnbs in Mombasa', destination: 'Mombasa', type: 'airbnb' },
            { name: 'Airbnbs in Diani', destination: 'Diani', type: 'airbnb' },
            { name: 'Airbnbs in Kisumu', destination: 'Kisumu', type: 'airbnb' },
            { name: 'Airbnbs in Nakuru', destination: 'Nakuru', type: 'airbnb' },
            { name: 'Airbnbs in Eldoret', destination: 'Eldoret', type: 'airbnb' }
        ]
    },
    
    // United Arab Emirates (Dubai)
    'AE': {
        domestic: [
            { name: 'Dubai hotels', destination: 'Dubai' },
            { name: 'Abu Dhabi hotels', destination: 'Abu Dhabi' },
            { name: 'Sharjah hotels', destination: 'Sharjah' },
            { name: 'Ajman hotels', destination: 'Ajman' },
            { name: 'Ras Al Khaimah hotels', destination: 'Ras Al Khaimah' },
            { name: 'Fujairah hotels', destination: 'Fujairah' },
            { name: 'Al Ain hotels', destination: 'Al Ain' },
            { name: 'Dubai Marina hotels', destination: 'Dubai Marina' },
            { name: 'Palm Jumeirah hotels', destination: 'Palm Jumeirah' },
            { name: 'Downtown Dubai hotels', destination: 'Downtown Dubai' }
        ],
        international: [
            { name: 'Hotels in London', destination: 'London' },
            { name: 'Hotels in Paris', destination: 'Paris' },
            { name: 'Hotels in Maldives', destination: 'Maldives' },
            { name: 'Hotels in Bangkok', destination: 'Bangkok' },
            { name: 'Hotels in Singapore', destination: 'Singapore' },
            { name: 'Hotels in Istanbul', destination: 'Istanbul' },
            { name: 'Hotels in Cairo', destination: 'Cairo' },
            { name: 'Hotels in Mumbai', destination: 'Mumbai' },
            { name: 'Hotels in New York', destination: 'New York' },
            { name: 'Hotels in Bali', destination: 'Bali' },
            { name: 'Hotels in Seychelles', destination: 'Seychelles' },
            { name: 'Hotels in Mauritius', destination: 'Mauritius' },
            { name: 'Hotels in Nairobi', destination: 'Nairobi' },
            { name: 'Hotels in Zanzibar', destination: 'Zanzibar' },
            { name: 'Hotels in Marrakech', destination: 'Marrakech' }
        ],
        hotels: [
            { name: 'Burj Al Arab', destination: 'Dubai', name_filter: 'Burj Al Arab' },
            { name: 'Atlantis The Palm', destination: 'Dubai', name_filter: 'Atlantis' },
            { name: 'Emirates Palace', destination: 'Abu Dhabi', name_filter: 'Emirates Palace' },
            { name: 'Armani Hotel Dubai', destination: 'Dubai', name_filter: 'Armani' },
            { name: 'Jumeirah Beach Hotel', destination: 'Dubai', name_filter: 'Jumeirah' },
            { name: 'Address Downtown', destination: 'Dubai', name_filter: 'Address' },
            { name: 'Waldorf Astoria Dubai', destination: 'Dubai', name_filter: 'Waldorf' },
            { name: 'Four Seasons Dubai', destination: 'Dubai', name_filter: 'Four Seasons' },
            { name: 'Ritz Carlton Dubai', destination: 'Dubai', name_filter: 'Ritz Carlton' },
            { name: 'St Regis Abu Dhabi', destination: 'Abu Dhabi', name_filter: 'St Regis' }
        ],
        villas: [
            { name: 'Villas in Palm Jumeirah', destination: 'Palm Jumeirah', type: 'villa' },
            { name: 'Villas in Dubai Marina', destination: 'Dubai Marina', type: 'villa' },
            { name: 'Villas in JBR', destination: 'JBR', type: 'villa' },
            { name: 'Villas in Abu Dhabi', destination: 'Abu Dhabi', type: 'villa' },
            { name: 'Villas in Ras Al Khaimah', destination: 'Ras Al Khaimah', type: 'villa' },
            { name: 'Beach Villas Dubai', destination: 'Dubai', type: 'villa' }
        ],
        airbnbs: [
            { name: 'Airbnbs in Dubai Marina', destination: 'Dubai Marina', type: 'airbnb' },
            { name: 'Airbnbs in Downtown Dubai', destination: 'Downtown Dubai', type: 'airbnb' },
            { name: 'Airbnbs in JBR', destination: 'JBR', type: 'airbnb' },
            { name: 'Airbnbs in Business Bay', destination: 'Business Bay', type: 'airbnb' },
            { name: 'Airbnbs in Abu Dhabi', destination: 'Abu Dhabi', type: 'airbnb' },
            { name: 'Airbnbs in Sharjah', destination: 'Sharjah', type: 'airbnb' }
        ]
    },
    
    // Default/Global
    'default': {
        domestic: [
            { name: 'Hotels near me', destination: '' },
            { name: 'City center hotels', destination: 'city center' },
            { name: 'Airport hotels', destination: 'airport' },
            { name: 'Beach hotels', destination: 'beach' },
            { name: 'Mountain resorts', destination: 'mountain' }
        ],
        international: [
            { name: 'Hotels in Paris', destination: 'Paris' },
            { name: 'Hotels in London', destination: 'London' },
            { name: 'Hotels in New York', destination: 'New York' },
            { name: 'Hotels in Dubai', destination: 'Dubai' },
            { name: 'Hotels in Tokyo', destination: 'Tokyo' },
            { name: 'Hotels in Rome', destination: 'Rome' },
            { name: 'Hotels in Barcelona', destination: 'Barcelona' },
            { name: 'Hotels in Bangkok', destination: 'Bangkok' },
            { name: 'Hotels in Singapore', destination: 'Singapore' },
            { name: 'Hotels in Bali', destination: 'Bali' },
            { name: 'Hotels in Maldives', destination: 'Maldives' },
            { name: 'Hotels in Amsterdam', destination: 'Amsterdam' },
            { name: 'Hotels in Istanbul', destination: 'Istanbul' },
            { name: 'Hotels in Sydney', destination: 'Sydney' },
            { name: 'Hotels in Miami', destination: 'Miami' }
        ],
        hotels: [
            { name: 'Luxury Hotels', destination: 'luxury', type: 'luxury' },
            { name: 'Budget Hotels', destination: 'budget', type: 'budget' },
            { name: 'Boutique Hotels', destination: 'boutique', type: 'boutique' },
            { name: 'Business Hotels', destination: 'business', type: 'business' },
            { name: 'Family Hotels', destination: 'family', type: 'family' },
            { name: 'Spa Hotels', destination: 'spa', type: 'spa' },
            { name: 'Resort Hotels', destination: 'resort', type: 'resort' },
            { name: 'Pet Friendly Hotels', destination: 'pet-friendly', type: 'pet-friendly' }
        ],
        villas: [
            { name: 'Beach Villas', destination: 'beach', type: 'villa' },
            { name: 'Mountain Villas', destination: 'mountain', type: 'villa' },
            { name: 'Luxury Villas', destination: 'luxury', type: 'villa' },
            { name: 'Private Pool Villas', destination: 'pool', type: 'villa' },
            { name: 'Family Villas', destination: 'family', type: 'villa' },
            { name: 'Romantic Villas', destination: 'romantic', type: 'villa' }
        ],
        airbnbs: [
            { name: 'Entire homes', destination: 'home', type: 'airbnb' },
            { name: 'Apartments', destination: 'apartment', type: 'airbnb' },
            { name: 'Unique stays', destination: 'unique', type: 'airbnb' },
            { name: 'Beachfront', destination: 'beachfront', type: 'airbnb' },
            { name: 'With pool', destination: 'pool', type: 'airbnb' },
            { name: 'Pet friendly', destination: 'pets', type: 'airbnb' }
        ]
    },
    
    // United States
    'US': {
        domestic: [
            { name: 'New York hotels', destination: 'New York' },
            { name: 'Los Angeles hotels', destination: 'Los Angeles' },
            { name: 'Las Vegas hotels', destination: 'Las Vegas' },
            { name: 'Miami hotels', destination: 'Miami' },
            { name: 'San Francisco hotels', destination: 'San Francisco' },
            { name: 'Chicago hotels', destination: 'Chicago' },
            { name: 'Orlando hotels', destination: 'Orlando' },
            { name: 'Seattle hotels', destination: 'Seattle' },
            { name: 'Boston hotels', destination: 'Boston' },
            { name: 'Nashville hotels', destination: 'Nashville' },
            { name: 'New Orleans hotels', destination: 'New Orleans' },
            { name: 'San Diego hotels', destination: 'San Diego' },
            { name: 'Austin hotels', destination: 'Austin' },
            { name: 'Denver hotels', destination: 'Denver' },
            { name: 'Hawaii hotels', destination: 'Hawaii' }
        ],
        international: [
            { name: 'Hotels in Cancun', destination: 'Cancun' },
            { name: 'Hotels in London', destination: 'London' },
            { name: 'Hotels in Paris', destination: 'Paris' },
            { name: 'Hotels in Rome', destination: 'Rome' },
            { name: 'Hotels in Barcelona', destination: 'Barcelona' },
            { name: 'Hotels in Tokyo', destination: 'Tokyo' },
            { name: 'Hotels in Punta Cana', destination: 'Punta Cana' },
            { name: 'Hotels in Cabo San Lucas', destination: 'Cabo San Lucas' },
            { name: 'Hotels in Caribbean', destination: 'Caribbean' },
            { name: 'Hotels in Bahamas', destination: 'Bahamas' },
            { name: 'Hotels in Jamaica', destination: 'Jamaica' },
            { name: 'Hotels in Dubai', destination: 'Dubai' },
            { name: 'Hotels in Amsterdam', destination: 'Amsterdam' },
            { name: 'Hotels in Dublin', destination: 'Dublin' },
            { name: 'Hotels in Sydney', destination: 'Sydney' }
        ],
        hotels: [
            { name: 'Marriott Hotels', destination: 'Marriott', brand: 'Marriott' },
            { name: 'Hilton Hotels', destination: 'Hilton', brand: 'Hilton' },
            { name: 'Hyatt Hotels', destination: 'Hyatt', brand: 'Hyatt' },
            { name: 'Best Western', destination: 'Best Western', brand: 'Best Western' },
            { name: 'Holiday Inn', destination: 'Holiday Inn', brand: 'Holiday Inn' },
            { name: 'Four Seasons', destination: 'Four Seasons', brand: 'Four Seasons' },
            { name: 'Ritz Carlton', destination: 'Ritz Carlton', brand: 'Ritz Carlton' },
            { name: 'W Hotels', destination: 'W Hotels', brand: 'W Hotels' }
        ],
        villas: [
            { name: 'Florida Villas', destination: 'Florida', type: 'villa' },
            { name: 'Hawaii Villas', destination: 'Hawaii', type: 'villa' },
            { name: 'California Villas', destination: 'California', type: 'villa' },
            { name: 'Palm Springs Villas', destination: 'Palm Springs', type: 'villa' },
            { name: 'Miami Villas', destination: 'Miami', type: 'villa' },
            { name: 'Malibu Villas', destination: 'Malibu', type: 'villa' }
        ],
        airbnbs: [
            { name: 'Airbnbs in New York', destination: 'New York', type: 'airbnb' },
            { name: 'Airbnbs in Los Angeles', destination: 'Los Angeles', type: 'airbnb' },
            { name: 'Airbnbs in Miami', destination: 'Miami', type: 'airbnb' },
            { name: 'Airbnbs in San Francisco', destination: 'San Francisco', type: 'airbnb' },
            { name: 'Airbnbs in Austin', destination: 'Austin', type: 'airbnb' },
            { name: 'Airbnbs in Nashville', destination: 'Nashville', type: 'airbnb' }
        ]
    },
    
    // United Kingdom
    'GB': {
        domestic: [
            { name: 'London hotels', destination: 'London' },
            { name: 'Manchester hotels', destination: 'Manchester' },
            { name: 'Edinburgh hotels', destination: 'Edinburgh' },
            { name: 'Birmingham hotels', destination: 'Birmingham' },
            { name: 'Liverpool hotels', destination: 'Liverpool' },
            { name: 'Bristol hotels', destination: 'Bristol' },
            { name: 'Glasgow hotels', destination: 'Glasgow' },
            { name: 'Brighton hotels', destination: 'Brighton' },
            { name: 'Bath hotels', destination: 'Bath' },
            { name: 'Oxford hotels', destination: 'Oxford' },
            { name: 'Cambridge hotels', destination: 'Cambridge' },
            { name: 'York hotels', destination: 'York' },
            { name: 'Cornwall hotels', destination: 'Cornwall' },
            { name: 'Lake District hotels', destination: 'Lake District' },
            { name: 'Cotswolds hotels', destination: 'Cotswolds' }
        ],
        international: [
            { name: 'Hotels in Paris', destination: 'Paris' },
            { name: 'Hotels in Amsterdam', destination: 'Amsterdam' },
            { name: 'Hotels in Barcelona', destination: 'Barcelona' },
            { name: 'Hotels in Rome', destination: 'Rome' },
            { name: 'Hotels in Dubai', destination: 'Dubai' },
            { name: 'Hotels in New York', destination: 'New York' },
            { name: 'Hotels in Ibiza', destination: 'Ibiza' },
            { name: 'Hotels in Malaga', destination: 'Malaga' },
            { name: 'Hotels in Tenerife', destination: 'Tenerife' },
            { name: 'Hotels in Algarve', destination: 'Algarve' },
            { name: 'Hotels in Majorca', destination: 'Majorca' },
            { name: 'Hotels in Maldives', destination: 'Maldives' },
            { name: 'Hotels in Bali', destination: 'Bali' },
            { name: 'Hotels in Thailand', destination: 'Thailand' },
            { name: 'Hotels in Greece', destination: 'Greece' }
        ],
        hotels: [
            { name: 'Premier Inn', destination: 'Premier Inn', brand: 'Premier Inn' },
            { name: 'Travelodge', destination: 'Travelodge', brand: 'Travelodge' },
            { name: 'The Ritz London', destination: 'London', name_filter: 'Ritz' },
            { name: 'Claridges', destination: 'London', name_filter: 'Claridges' },
            { name: 'Savoy Hotel', destination: 'London', name_filter: 'Savoy' },
            { name: 'Gleneagles', destination: 'Scotland', name_filter: 'Gleneagles' }
        ],
        villas: [
            { name: 'Villas in Cornwall', destination: 'Cornwall', type: 'villa' },
            { name: 'Villas in Devon', destination: 'Devon', type: 'villa' },
            { name: 'Villas in Lake District', destination: 'Lake District', type: 'villa' },
            { name: 'Villas in Cotswolds', destination: 'Cotswolds', type: 'villa' },
            { name: 'Villas in Scotland', destination: 'Scotland', type: 'villa' }
        ],
        airbnbs: [
            { name: 'Airbnbs in London', destination: 'London', type: 'airbnb' },
            { name: 'Airbnbs in Edinburgh', destination: 'Edinburgh', type: 'airbnb' },
            { name: 'Airbnbs in Manchester', destination: 'Manchester', type: 'airbnb' },
            { name: 'Airbnbs in Brighton', destination: 'Brighton', type: 'airbnb' },
            { name: 'Airbnbs in Bath', destination: 'Bath', type: 'airbnb' },
            { name: 'Airbnbs in Cornwall', destination: 'Cornwall', type: 'airbnb' }
        ]
    },
    
    // Nigeria
    'NG': {
        domestic: [
            { name: 'Lagos hotels', destination: 'Lagos' },
            { name: 'Abuja hotels', destination: 'Abuja' },
            { name: 'Port Harcourt hotels', destination: 'Port Harcourt' },
            { name: 'Ibadan hotels', destination: 'Ibadan' },
            { name: 'Kano hotels', destination: 'Kano' },
            { name: 'Enugu hotels', destination: 'Enugu' },
            { name: 'Calabar hotels', destination: 'Calabar' },
            { name: 'Benin City hotels', destination: 'Benin City' },
            { name: 'Uyo hotels', destination: 'Uyo' },
            { name: 'Warri hotels', destination: 'Warri' },
            { name: 'Owerri hotels', destination: 'Owerri' },
            { name: 'Kaduna hotels', destination: 'Kaduna' },
            { name: 'Jos hotels', destination: 'Jos' },
            { name: 'Abeokuta hotels', destination: 'Abeokuta' },
            { name: 'Asaba hotels', destination: 'Asaba' }
        ],
        international: [
            { name: 'Hotels in Dubai', destination: 'Dubai' },
            { name: 'Hotels in London', destination: 'London' },
            { name: 'Hotels in Accra', destination: 'Accra' },
            { name: 'Hotels in Johannesburg', destination: 'Johannesburg' },
            { name: 'Hotels in Nairobi', destination: 'Nairobi' },
            { name: 'Hotels in New York', destination: 'New York' },
            { name: 'Hotels in Paris', destination: 'Paris' },
            { name: 'Hotels in Amsterdam', destination: 'Amsterdam' },
            { name: 'Hotels in Atlanta', destination: 'Atlanta' },
            { name: 'Hotels in Toronto', destination: 'Toronto' },
            { name: 'Hotels in Cape Town', destination: 'Cape Town' },
            { name: 'Hotels in Cairo', destination: 'Cairo' },
            { name: 'Hotels in Zanzibar', destination: 'Zanzibar' },
            { name: 'Hotels in Kigali', destination: 'Kigali' },
            { name: 'Hotels in Marrakech', destination: 'Marrakech' }
        ],
        hotels: [
            { name: 'Eko Hotels Lagos', destination: 'Lagos', name_filter: 'Eko' },
            { name: 'Transcorp Hilton Abuja', destination: 'Abuja', name_filter: 'Transcorp' },
            { name: 'Four Points Lagos', destination: 'Lagos', name_filter: 'Four Points' },
            { name: 'Radisson Blu Lagos', destination: 'Lagos', name_filter: 'Radisson' },
            { name: 'InterContinental Lagos', destination: 'Lagos', name_filter: 'InterContinental' },
            { name: 'Sheraton Lagos', destination: 'Lagos', name_filter: 'Sheraton' },
            { name: 'Oriental Hotel Lagos', destination: 'Lagos', name_filter: 'Oriental' },
            { name: 'Protea Hotels', destination: 'Protea', brand: 'Protea' }
        ],
        villas: [
            { name: 'Villas in Lekki', destination: 'Lekki', type: 'villa' },
            { name: 'Villas in Victoria Island', destination: 'Victoria Island', type: 'villa' },
            { name: 'Villas in Ikoyi', destination: 'Ikoyi', type: 'villa' },
            { name: 'Villas in Abuja', destination: 'Abuja', type: 'villa' },
            { name: 'Beach Villas Lagos', destination: 'Lagos', type: 'villa' },
            { name: 'Villas in Calabar', destination: 'Calabar', type: 'villa' }
        ],
        airbnbs: [
            { name: 'Airbnbs in Lagos', destination: 'Lagos', type: 'airbnb' },
            { name: 'Airbnbs in Lekki', destination: 'Lekki', type: 'airbnb' },
            { name: 'Airbnbs in Victoria Island', destination: 'Victoria Island', type: 'airbnb' },
            { name: 'Airbnbs in Abuja', destination: 'Abuja', type: 'airbnb' },
            { name: 'Airbnbs in Port Harcourt', destination: 'Port Harcourt', type: 'airbnb' },
            { name: 'Airbnbs in Ibadan', destination: 'Ibadan', type: 'airbnb' }
        ]
    },
    
    // South Africa
    'ZA': {
        domestic: [
            { name: 'Cape Town hotels', destination: 'Cape Town' },
            { name: 'Johannesburg hotels', destination: 'Johannesburg' },
            { name: 'Durban hotels', destination: 'Durban' },
            { name: 'Pretoria hotels', destination: 'Pretoria' },
            { name: 'Stellenbosch hotels', destination: 'Stellenbosch' },
            { name: 'Franschhoek hotels', destination: 'Franschhoek' },
            { name: 'Knysna hotels', destination: 'Knysna' },
            { name: 'Port Elizabeth hotels', destination: 'Port Elizabeth' },
            { name: 'Kruger Park lodges', destination: 'Kruger National Park' },
            { name: 'Sun City hotels', destination: 'Sun City' },
            { name: 'Garden Route hotels', destination: 'Garden Route' },
            { name: 'Hermanus hotels', destination: 'Hermanus' },
            { name: 'Plettenberg Bay hotels', destination: 'Plettenberg Bay' },
            { name: 'Sandton hotels', destination: 'Sandton' },
            { name: 'Umhlanga hotels', destination: 'Umhlanga' }
        ],
        international: [
            { name: 'Hotels in Dubai', destination: 'Dubai' },
            { name: 'Hotels in Mauritius', destination: 'Mauritius' },
            { name: 'Hotels in Zanzibar', destination: 'Zanzibar' },
            { name: 'Hotels in Victoria Falls', destination: 'Victoria Falls' },
            { name: 'Hotels in London', destination: 'London' },
            { name: 'Hotels in Amsterdam', destination: 'Amsterdam' },
            { name: 'Hotels in Nairobi', destination: 'Nairobi' },
            { name: 'Hotels in Windhoek', destination: 'Windhoek' },
            { name: 'Hotels in Maputo', destination: 'Maputo' },
            { name: 'Hotels in Seychelles', destination: 'Seychelles' },
            { name: 'Hotels in Bali', destination: 'Bali' },
            { name: 'Hotels in Bangkok', destination: 'Bangkok' },
            { name: 'Hotels in New York', destination: 'New York' },
            { name: 'Hotels in Paris', destination: 'Paris' },
            { name: 'Hotels in Maldives', destination: 'Maldives' }
        ],
        hotels: [
            { name: 'Sun International Hotels', destination: 'Sun International', brand: 'Sun International' },
            { name: 'Protea Hotels', destination: 'Protea', brand: 'Protea' },
            { name: 'Tsogo Sun Hotels', destination: 'Tsogo Sun', brand: 'Tsogo Sun' },
            { name: 'One&Only Cape Town', destination: 'Cape Town', name_filter: 'One Only' },
            { name: 'Table Bay Hotel', destination: 'Cape Town', name_filter: 'Table Bay' },
            { name: 'Mount Nelson Hotel', destination: 'Cape Town', name_filter: 'Mount Nelson' },
            { name: 'Saxon Hotel Johannesburg', destination: 'Johannesburg', name_filter: 'Saxon' },
            { name: 'Oyster Box Durban', destination: 'Durban', name_filter: 'Oyster Box' }
        ],
        villas: [
            { name: 'Villas in Cape Town', destination: 'Cape Town', type: 'villa' },
            { name: 'Villas in Camps Bay', destination: 'Camps Bay', type: 'villa' },
            { name: 'Villas in Clifton', destination: 'Clifton', type: 'villa' },
            { name: 'Villas in Franschhoek', destination: 'Franschhoek', type: 'villa' },
            { name: 'Villas in Plettenberg Bay', destination: 'Plettenberg Bay', type: 'villa' },
            { name: 'Villas in Umhlanga', destination: 'Umhlanga', type: 'villa' }
        ],
        airbnbs: [
            { name: 'Airbnbs in Cape Town', destination: 'Cape Town', type: 'airbnb' },
            { name: 'Airbnbs in Johannesburg', destination: 'Johannesburg', type: 'airbnb' },
            { name: 'Airbnbs in Durban', destination: 'Durban', type: 'airbnb' },
            { name: 'Airbnbs in Stellenbosch', destination: 'Stellenbosch', type: 'airbnb' },
            { name: 'Airbnbs in Camps Bay', destination: 'Camps Bay', type: 'airbnb' },
            { name: 'Airbnbs in Sandton', destination: 'Sandton', type: 'airbnb' }
        ]
    },
    
    // India
    'IN': {
        domestic: [
            { name: 'Mumbai hotels', destination: 'Mumbai' },
            { name: 'Delhi hotels', destination: 'Delhi' },
            { name: 'Bangalore hotels', destination: 'Bangalore' },
            { name: 'Goa hotels', destination: 'Goa' },
            { name: 'Jaipur hotels', destination: 'Jaipur' },
            { name: 'Chennai hotels', destination: 'Chennai' },
            { name: 'Hyderabad hotels', destination: 'Hyderabad' },
            { name: 'Kolkata hotels', destination: 'Kolkata' },
            { name: 'Udaipur hotels', destination: 'Udaipur' },
            { name: 'Kerala hotels', destination: 'Kerala' },
            { name: 'Agra hotels', destination: 'Agra' },
            { name: 'Shimla hotels', destination: 'Shimla' },
            { name: 'Manali hotels', destination: 'Manali' },
            { name: 'Rishikesh hotels', destination: 'Rishikesh' },
            { name: 'Pune hotels', destination: 'Pune' }
        ],
        international: [
            { name: 'Hotels in Dubai', destination: 'Dubai' },
            { name: 'Hotels in Singapore', destination: 'Singapore' },
            { name: 'Hotels in Bangkok', destination: 'Bangkok' },
            { name: 'Hotels in Maldives', destination: 'Maldives' },
            { name: 'Hotels in Bali', destination: 'Bali' },
            { name: 'Hotels in London', destination: 'London' },
            { name: 'Hotels in Paris', destination: 'Paris' },
            { name: 'Hotels in New York', destination: 'New York' },
            { name: 'Hotels in Sri Lanka', destination: 'Sri Lanka' },
            { name: 'Hotels in Nepal', destination: 'Nepal' },
            { name: 'Hotels in Bhutan', destination: 'Bhutan' },
            { name: 'Hotels in Mauritius', destination: 'Mauritius' },
            { name: 'Hotels in Phuket', destination: 'Phuket' },
            { name: 'Hotels in Abu Dhabi', destination: 'Abu Dhabi' },
            { name: 'Hotels in Malaysia', destination: 'Malaysia' }
        ],
        hotels: [
            { name: 'Taj Hotels', destination: 'Taj', brand: 'Taj' },
            { name: 'Oberoi Hotels', destination: 'Oberoi', brand: 'Oberoi' },
            { name: 'ITC Hotels', destination: 'ITC', brand: 'ITC' },
            { name: 'Leela Palace', destination: 'Leela', brand: 'Leela' },
            { name: 'Marriott Hotels India', destination: 'Marriott', brand: 'Marriott' },
            { name: 'Radisson Hotels India', destination: 'Radisson', brand: 'Radisson' },
            { name: 'OYO Rooms', destination: 'OYO', brand: 'OYO' },
            { name: 'Trident Hotels', destination: 'Trident', brand: 'Trident' }
        ],
        villas: [
            { name: 'Villas in Goa', destination: 'Goa', type: 'villa' },
            { name: 'Villas in Kerala', destination: 'Kerala', type: 'villa' },
            { name: 'Villas in Udaipur', destination: 'Udaipur', type: 'villa' },
            { name: 'Villas in Jaipur', destination: 'Jaipur', type: 'villa' },
            { name: 'Villas in Lonavala', destination: 'Lonavala', type: 'villa' },
            { name: 'Beach Villas Goa', destination: 'Goa', type: 'villa' }
        ],
        airbnbs: [
            { name: 'Airbnbs in Mumbai', destination: 'Mumbai', type: 'airbnb' },
            { name: 'Airbnbs in Delhi', destination: 'Delhi', type: 'airbnb' },
            { name: 'Airbnbs in Goa', destination: 'Goa', type: 'airbnb' },
            { name: 'Airbnbs in Bangalore', destination: 'Bangalore', type: 'airbnb' },
            { name: 'Airbnbs in Jaipur', destination: 'Jaipur', type: 'airbnb' },
            { name: 'Airbnbs in Kerala', destination: 'Kerala', type: 'airbnb' }
        ]
    },
    
    // Tanzania
    'TZ': {
        domestic: [
            { name: 'Dar es Salaam hotels', destination: 'Dar es Salaam' },
            { name: 'Zanzibar hotels', destination: 'Zanzibar' },
            { name: 'Arusha hotels', destination: 'Arusha' },
            { name: 'Moshi hotels', destination: 'Moshi' },
            { name: 'Serengeti lodges', destination: 'Serengeti' },
            { name: 'Ngorongoro lodges', destination: 'Ngorongoro' },
            { name: 'Stone Town hotels', destination: 'Stone Town' },
            { name: 'Mwanza hotels', destination: 'Mwanza' },
            { name: 'Kilimanjaro hotels', destination: 'Kilimanjaro' },
            { name: 'Pemba Island hotels', destination: 'Pemba Island' }
        ],
        international: [
            { name: 'Hotels in Nairobi', destination: 'Nairobi' },
            { name: 'Hotels in Dubai', destination: 'Dubai' },
            { name: 'Hotels in Johannesburg', destination: 'Johannesburg' },
            { name: 'Hotels in Cape Town', destination: 'Cape Town' },
            { name: 'Hotels in Kigali', destination: 'Kigali' },
            { name: 'Hotels in Kampala', destination: 'Kampala' },
            { name: 'Hotels in Mombasa', destination: 'Mombasa' },
            { name: 'Hotels in Mauritius', destination: 'Mauritius' },
            { name: 'Hotels in Seychelles', destination: 'Seychelles' },
            { name: 'Hotels in London', destination: 'London' }
        ],
        hotels: [
            { name: 'Serena Hotels Tanzania', destination: 'Tanzania', name_filter: 'Serena' },
            { name: 'Four Seasons Serengeti', destination: 'Serengeti', name_filter: 'Four Seasons' },
            { name: 'Park Hyatt Zanzibar', destination: 'Zanzibar', name_filter: 'Park Hyatt' },
            { name: 'Baraza Resort Zanzibar', destination: 'Zanzibar', name_filter: 'Baraza' },
            { name: 'Kilimanjaro Hotel', destination: 'Dar es Salaam', name_filter: 'Kilimanjaro' }
        ],
        villas: [
            { name: 'Villas in Zanzibar', destination: 'Zanzibar', type: 'villa' },
            { name: 'Beach Villas Zanzibar', destination: 'Zanzibar', type: 'villa' },
            { name: 'Villas in Dar es Salaam', destination: 'Dar es Salaam', type: 'villa' },
            { name: 'Villas in Arusha', destination: 'Arusha', type: 'villa' }
        ],
        airbnbs: [
            { name: 'Airbnbs in Zanzibar', destination: 'Zanzibar', type: 'airbnb' },
            { name: 'Airbnbs in Dar es Salaam', destination: 'Dar es Salaam', type: 'airbnb' },
            { name: 'Airbnbs in Arusha', destination: 'Arusha', type: 'airbnb' },
            { name: 'Airbnbs in Stone Town', destination: 'Stone Town', type: 'airbnb' }
        ]
    },
    
    // Uganda
    'UG': {
        domestic: [
            { name: 'Kampala hotels', destination: 'Kampala' },
            { name: 'Entebbe hotels', destination: 'Entebbe' },
            { name: 'Jinja hotels', destination: 'Jinja' },
            { name: 'Bwindi lodges', destination: 'Bwindi' },
            { name: 'Queen Elizabeth NP lodges', destination: 'Queen Elizabeth National Park' },
            { name: 'Murchison Falls lodges', destination: 'Murchison Falls' },
            { name: 'Fort Portal hotels', destination: 'Fort Portal' },
            { name: 'Mbale hotels', destination: 'Mbale' }
        ],
        international: [
            { name: 'Hotels in Nairobi', destination: 'Nairobi' },
            { name: 'Hotels in Kigali', destination: 'Kigali' },
            { name: 'Hotels in Dar es Salaam', destination: 'Dar es Salaam' },
            { name: 'Hotels in Dubai', destination: 'Dubai' },
            { name: 'Hotels in Johannesburg', destination: 'Johannesburg' },
            { name: 'Hotels in London', destination: 'London' },
            { name: 'Hotels in Zanzibar', destination: 'Zanzibar' },
            { name: 'Hotels in Mombasa', destination: 'Mombasa' }
        ],
        hotels: [
            { name: 'Serena Hotel Kampala', destination: 'Kampala', name_filter: 'Serena' },
            { name: 'Sheraton Kampala', destination: 'Kampala', name_filter: 'Sheraton' },
            { name: 'Lake Victoria Serena', destination: 'Entebbe', name_filter: 'Serena' },
            { name: 'Protea Hotel Kampala', destination: 'Kampala', name_filter: 'Protea' }
        ],
        villas: [
            { name: 'Villas in Entebbe', destination: 'Entebbe', type: 'villa' },
            { name: 'Villas in Kampala', destination: 'Kampala', type: 'villa' },
            { name: 'Lakeside Villas', destination: 'Lake Victoria', type: 'villa' }
        ],
        airbnbs: [
            { name: 'Airbnbs in Kampala', destination: 'Kampala', type: 'airbnb' },
            { name: 'Airbnbs in Entebbe', destination: 'Entebbe', type: 'airbnb' },
            { name: 'Airbnbs in Jinja', destination: 'Jinja', type: 'airbnb' }
        ]
    },
    
    // Rwanda
    'RW': {
        domestic: [
            { name: 'Kigali hotels', destination: 'Kigali' },
            { name: 'Volcanoes NP lodges', destination: 'Volcanoes National Park' },
            { name: 'Lake Kivu hotels', destination: 'Lake Kivu' },
            { name: 'Gisenyi hotels', destination: 'Gisenyi' },
            { name: 'Musanze hotels', destination: 'Musanze' },
            { name: 'Nyungwe Forest lodges', destination: 'Nyungwe Forest' },
            { name: 'Rubavu hotels', destination: 'Rubavu' }
        ],
        international: [
            { name: 'Hotels in Nairobi', destination: 'Nairobi' },
            { name: 'Hotels in Kampala', destination: 'Kampala' },
            { name: 'Hotels in Dar es Salaam', destination: 'Dar es Salaam' },
            { name: 'Hotels in Dubai', destination: 'Dubai' },
            { name: 'Hotels in Johannesburg', destination: 'Johannesburg' },
            { name: 'Hotels in Addis Ababa', destination: 'Addis Ababa' },
            { name: 'Hotels in Zanzibar', destination: 'Zanzibar' },
            { name: 'Hotels in Mombasa', destination: 'Mombasa' }
        ],
        hotels: [
            { name: 'Kigali Serena Hotel', destination: 'Kigali', name_filter: 'Serena' },
            { name: 'Radisson Blu Kigali', destination: 'Kigali', name_filter: 'Radisson' },
            { name: 'Marriott Kigali', destination: 'Kigali', name_filter: 'Marriott' },
            { name: 'One&Only Gorillas Nest', destination: 'Volcanoes', name_filter: 'One Only' },
            { name: 'Bisate Lodge', destination: 'Volcanoes', name_filter: 'Bisate' }
        ],
        villas: [
            { name: 'Villas in Kigali', destination: 'Kigali', type: 'villa' },
            { name: 'Villas Lake Kivu', destination: 'Lake Kivu', type: 'villa' },
            { name: 'Lakeside Villas Gisenyi', destination: 'Gisenyi', type: 'villa' }
        ],
        airbnbs: [
            { name: 'Airbnbs in Kigali', destination: 'Kigali', type: 'airbnb' },
            { name: 'Airbnbs in Gisenyi', destination: 'Gisenyi', type: 'airbnb' },
            { name: 'Airbnbs in Musanze', destination: 'Musanze', type: 'airbnb' }
        ]
    },
    
    // Ethiopia
    'ET': {
        domestic: [
            { name: 'Addis Ababa hotels', destination: 'Addis Ababa' },
            { name: 'Lalibela hotels', destination: 'Lalibela' },
            { name: 'Gondar hotels', destination: 'Gondar' },
            { name: 'Axum hotels', destination: 'Axum' },
            { name: 'Bahir Dar hotels', destination: 'Bahir Dar' },
            { name: 'Hawassa hotels', destination: 'Hawassa' },
            { name: 'Dire Dawa hotels', destination: 'Dire Dawa' },
            { name: 'Harar hotels', destination: 'Harar' },
            { name: 'Simien Mountains lodges', destination: 'Simien Mountains' },
            { name: 'Omo Valley lodges', destination: 'Omo Valley' }
        ],
        international: [
            { name: 'Hotels in Dubai', destination: 'Dubai' },
            { name: 'Hotels in Nairobi', destination: 'Nairobi' },
            { name: 'Hotels in Cairo', destination: 'Cairo' },
            { name: 'Hotels in Johannesburg', destination: 'Johannesburg' },
            { name: 'Hotels in Kigali', destination: 'Kigali' },
            { name: 'Hotels in London', destination: 'London' },
            { name: 'Hotels in Bangkok', destination: 'Bangkok' },
            { name: 'Hotels in Istanbul', destination: 'Istanbul' }
        ],
        hotels: [
            { name: 'Sheraton Addis', destination: 'Addis Ababa', name_filter: 'Sheraton' },
            { name: 'Hyatt Regency Addis', destination: 'Addis Ababa', name_filter: 'Hyatt' },
            { name: 'Radisson Blu Addis', destination: 'Addis Ababa', name_filter: 'Radisson' },
            { name: 'Marriott Addis Ababa', destination: 'Addis Ababa', name_filter: 'Marriott' },
            { name: 'Mountain View Hotel Lalibela', destination: 'Lalibela', name_filter: 'Mountain View' }
        ],
        villas: [
            { name: 'Villas in Addis Ababa', destination: 'Addis Ababa', type: 'villa' },
            { name: 'Villas in Hawassa', destination: 'Hawassa', type: 'villa' },
            { name: 'Lake Tana Villas', destination: 'Lake Tana', type: 'villa' }
        ],
        airbnbs: [
            { name: 'Airbnbs in Addis Ababa', destination: 'Addis Ababa', type: 'airbnb' },
            { name: 'Airbnbs in Bahir Dar', destination: 'Bahir Dar', type: 'airbnb' },
            { name: 'Airbnbs in Hawassa', destination: 'Hawassa', type: 'airbnb' }
        ]
    },
    
    // Ghana
    'GH': {
        domestic: [
            { name: 'Accra hotels', destination: 'Accra' },
            { name: 'Kumasi hotels', destination: 'Kumasi' },
            { name: 'Cape Coast hotels', destination: 'Cape Coast' },
            { name: 'Takoradi hotels', destination: 'Takoradi' },
            { name: 'Tamale hotels', destination: 'Tamale' },
            { name: 'Ada Foah hotels', destination: 'Ada Foah' },
            { name: 'Elmina hotels', destination: 'Elmina' },
            { name: 'Kokrobite hotels', destination: 'Kokrobite' }
        ],
        international: [
            { name: 'Hotels in Lagos', destination: 'Lagos' },
            { name: 'Hotels in Dubai', destination: 'Dubai' },
            { name: 'Hotels in London', destination: 'London' },
            { name: 'Hotels in Abidjan', destination: 'Abidjan' },
            { name: 'Hotels in Johannesburg', destination: 'Johannesburg' },
            { name: 'Hotels in Nairobi', destination: 'Nairobi' },
            { name: 'Hotels in New York', destination: 'New York' },
            { name: 'Hotels in Amsterdam', destination: 'Amsterdam' }
        ],
        hotels: [
            { name: 'Kempinski Hotel Accra', destination: 'Accra', name_filter: 'Kempinski' },
            { name: 'Movenpick Ambassador Accra', destination: 'Accra', name_filter: 'Movenpick' },
            { name: 'Labadi Beach Hotel', destination: 'Accra', name_filter: 'Labadi' },
            { name: 'African Regent Hotel', destination: 'Accra', name_filter: 'African Regent' },
            { name: 'Golden Tulip Accra', destination: 'Accra', name_filter: 'Golden Tulip' }
        ],
        villas: [
            { name: 'Villas in Accra', destination: 'Accra', type: 'villa' },
            { name: 'Beach Villas Ada', destination: 'Ada', type: 'villa' },
            { name: 'Villas in Cape Coast', destination: 'Cape Coast', type: 'villa' }
        ],
        airbnbs: [
            { name: 'Airbnbs in Accra', destination: 'Accra', type: 'airbnb' },
            { name: 'Airbnbs in East Legon', destination: 'East Legon', type: 'airbnb' },
            { name: 'Airbnbs in Cape Coast', destination: 'Cape Coast', type: 'airbnb' },
            { name: 'Airbnbs in Kumasi', destination: 'Kumasi', type: 'airbnb' }
        ]
    },
    
    // Egypt
    'EG': {
        domestic: [
            { name: 'Cairo hotels', destination: 'Cairo' },
            { name: 'Sharm El Sheikh hotels', destination: 'Sharm El Sheikh' },
            { name: 'Hurghada hotels', destination: 'Hurghada' },
            { name: 'Luxor hotels', destination: 'Luxor' },
            { name: 'Aswan hotels', destination: 'Aswan' },
            { name: 'Alexandria hotels', destination: 'Alexandria' },
            { name: 'Dahab hotels', destination: 'Dahab' },
            { name: 'Marsa Alam hotels', destination: 'Marsa Alam' },
            { name: 'El Gouna hotels', destination: 'El Gouna' },
            { name: 'Ain Sokhna hotels', destination: 'Ain Sokhna' }
        ],
        international: [
            { name: 'Hotels in Dubai', destination: 'Dubai' },
            { name: 'Hotels in Istanbul', destination: 'Istanbul' },
            { name: 'Hotels in Amman', destination: 'Amman' },
            { name: 'Hotels in Beirut', destination: 'Beirut' },
            { name: 'Hotels in London', destination: 'London' },
            { name: 'Hotels in Paris', destination: 'Paris' },
            { name: 'Hotels in Rome', destination: 'Rome' },
            { name: 'Hotels in Athens', destination: 'Athens' },
            { name: 'Hotels in Riyadh', destination: 'Riyadh' },
            { name: 'Hotels in Jeddah', destination: 'Jeddah' }
        ],
        hotels: [
            { name: 'Four Seasons Cairo', destination: 'Cairo', name_filter: 'Four Seasons' },
            { name: 'Marriott Mena House', destination: 'Cairo', name_filter: 'Mena House' },
            { name: 'Sofitel Legend Old Cataract', destination: 'Aswan', name_filter: 'Sofitel' },
            { name: 'Steigenberger Hotels Egypt', destination: 'Steigenberger', brand: 'Steigenberger' },
            { name: 'Rixos Sharm El Sheikh', destination: 'Sharm El Sheikh', name_filter: 'Rixos' }
        ],
        villas: [
            { name: 'Villas in Sharm El Sheikh', destination: 'Sharm El Sheikh', type: 'villa' },
            { name: 'Villas in Hurghada', destination: 'Hurghada', type: 'villa' },
            { name: 'Villas in El Gouna', destination: 'El Gouna', type: 'villa' },
            { name: 'Red Sea Villas', destination: 'Red Sea', type: 'villa' }
        ],
        airbnbs: [
            { name: 'Airbnbs in Cairo', destination: 'Cairo', type: 'airbnb' },
            { name: 'Airbnbs in Hurghada', destination: 'Hurghada', type: 'airbnb' },
            { name: 'Airbnbs in Sharm El Sheikh', destination: 'Sharm El Sheikh', type: 'airbnb' },
            { name: 'Airbnbs in Luxor', destination: 'Luxor', type: 'airbnb' }
        ]
    },
    
    // Saudi Arabia
    'SA': {
        domestic: [
            { name: 'Riyadh hotels', destination: 'Riyadh' },
            { name: 'Jeddah hotels', destination: 'Jeddah' },
            { name: 'Makkah hotels', destination: 'Makkah' },
            { name: 'Madinah hotels', destination: 'Madinah' },
            { name: 'Dammam hotels', destination: 'Dammam' },
            { name: 'Al Khobar hotels', destination: 'Al Khobar' },
            { name: 'Taif hotels', destination: 'Taif' },
            { name: 'Abha hotels', destination: 'Abha' },
            { name: 'AlUla hotels', destination: 'AlUla' },
            { name: 'NEOM hotels', destination: 'NEOM' }
        ],
        international: [
            { name: 'Hotels in Dubai', destination: 'Dubai' },
            { name: 'Hotels in Bahrain', destination: 'Bahrain' },
            { name: 'Hotels in Cairo', destination: 'Cairo' },
            { name: 'Hotels in Istanbul', destination: 'Istanbul' },
            { name: 'Hotels in London', destination: 'London' },
            { name: 'Hotels in Paris', destination: 'Paris' },
            { name: 'Hotels in Kuala Lumpur', destination: 'Kuala Lumpur' },
            { name: 'Hotels in Maldives', destination: 'Maldives' }
        ],
        hotels: [
            { name: 'Four Seasons Riyadh', destination: 'Riyadh', name_filter: 'Four Seasons' },
            { name: 'Ritz Carlton Riyadh', destination: 'Riyadh', name_filter: 'Ritz Carlton' },
            { name: 'Rosewood Jeddah', destination: 'Jeddah', name_filter: 'Rosewood' },
            { name: 'Hilton Makkah', destination: 'Makkah', name_filter: 'Hilton' },
            { name: 'Raffles Makkah Palace', destination: 'Makkah', name_filter: 'Raffles' },
            { name: 'Banyan Tree AlUla', destination: 'AlUla', name_filter: 'Banyan Tree' }
        ],
        villas: [
            { name: 'Villas in Jeddah', destination: 'Jeddah', type: 'villa' },
            { name: 'Villas in Riyadh', destination: 'Riyadh', type: 'villa' },
            { name: 'Red Sea Villas', destination: 'Red Sea', type: 'villa' },
            { name: 'Desert Villas AlUla', destination: 'AlUla', type: 'villa' }
        ],
        airbnbs: [
            { name: 'Airbnbs in Riyadh', destination: 'Riyadh', type: 'airbnb' },
            { name: 'Airbnbs in Jeddah', destination: 'Jeddah', type: 'airbnb' },
            { name: 'Airbnbs in Al Khobar', destination: 'Al Khobar', type: 'airbnb' },
            { name: 'Airbnbs in Abha', destination: 'Abha', type: 'airbnb' }
        ]
    },
    
    // Canada
    'CA': {
        domestic: [
            { name: 'Toronto hotels', destination: 'Toronto' },
            { name: 'Vancouver hotels', destination: 'Vancouver' },
            { name: 'Montreal hotels', destination: 'Montreal' },
            { name: 'Calgary hotels', destination: 'Calgary' },
            { name: 'Ottawa hotels', destination: 'Ottawa' },
            { name: 'Quebec City hotels', destination: 'Quebec City' },
            { name: 'Banff hotels', destination: 'Banff' },
            { name: 'Whistler hotels', destination: 'Whistler' },
            { name: 'Niagara Falls hotels', destination: 'Niagara Falls' },
            { name: 'Victoria hotels', destination: 'Victoria' },
            { name: 'Halifax hotels', destination: 'Halifax' },
            { name: 'Edmonton hotels', destination: 'Edmonton' }
        ],
        international: [
            { name: 'Hotels in New York', destination: 'New York' },
            { name: 'Hotels in Las Vegas', destination: 'Las Vegas' },
            { name: 'Hotels in Los Angeles', destination: 'Los Angeles' },
            { name: 'Hotels in Miami', destination: 'Miami' },
            { name: 'Hotels in London', destination: 'London' },
            { name: 'Hotels in Paris', destination: 'Paris' },
            { name: 'Hotels in Cancun', destination: 'Cancun' },
            { name: 'Hotels in Caribbean', destination: 'Caribbean' },
            { name: 'Hotels in Hawaii', destination: 'Hawaii' },
            { name: 'Hotels in Cuba', destination: 'Cuba' }
        ],
        hotels: [
            { name: 'Fairmont Hotels', destination: 'Fairmont', brand: 'Fairmont' },
            { name: 'Four Seasons Canada', destination: 'Four Seasons', brand: 'Four Seasons' },
            { name: 'Delta Hotels', destination: 'Delta', brand: 'Delta' },
            { name: 'Marriott Canada', destination: 'Marriott', brand: 'Marriott' },
            { name: 'Hilton Canada', destination: 'Hilton', brand: 'Hilton' }
        ],
        villas: [
            { name: 'Villas in Whistler', destination: 'Whistler', type: 'villa' },
            { name: 'Villas in Banff', destination: 'Banff', type: 'villa' },
            { name: 'Villas in Muskoka', destination: 'Muskoka', type: 'villa' },
            { name: 'Villas in Vancouver', destination: 'Vancouver', type: 'villa' }
        ],
        airbnbs: [
            { name: 'Airbnbs in Toronto', destination: 'Toronto', type: 'airbnb' },
            { name: 'Airbnbs in Vancouver', destination: 'Vancouver', type: 'airbnb' },
            { name: 'Airbnbs in Montreal', destination: 'Montreal', type: 'airbnb' },
            { name: 'Airbnbs in Whistler', destination: 'Whistler', type: 'airbnb' },
            { name: 'Airbnbs in Quebec City', destination: 'Quebec City', type: 'airbnb' }
        ]
    },
    
    // Australia
    'AU': {
        domestic: [
            { name: 'Sydney hotels', destination: 'Sydney' },
            { name: 'Melbourne hotels', destination: 'Melbourne' },
            { name: 'Brisbane hotels', destination: 'Brisbane' },
            { name: 'Gold Coast hotels', destination: 'Gold Coast' },
            { name: 'Perth hotels', destination: 'Perth' },
            { name: 'Cairns hotels', destination: 'Cairns' },
            { name: 'Adelaide hotels', destination: 'Adelaide' },
            { name: 'Hobart hotels', destination: 'Hobart' },
            { name: 'Byron Bay hotels', destination: 'Byron Bay' },
            { name: 'Great Barrier Reef hotels', destination: 'Great Barrier Reef' },
            { name: 'Uluru hotels', destination: 'Uluru' },
            { name: 'Hunter Valley hotels', destination: 'Hunter Valley' }
        ],
        international: [
            { name: 'Hotels in Bali', destination: 'Bali' },
            { name: 'Hotels in Fiji', destination: 'Fiji' },
            { name: 'Hotels in New Zealand', destination: 'New Zealand' },
            { name: 'Hotels in Singapore', destination: 'Singapore' },
            { name: 'Hotels in Thailand', destination: 'Thailand' },
            { name: 'Hotels in Japan', destination: 'Japan' },
            { name: 'Hotels in Hawaii', destination: 'Hawaii' },
            { name: 'Hotels in Maldives', destination: 'Maldives' },
            { name: 'Hotels in London', destination: 'London' },
            { name: 'Hotels in Los Angeles', destination: 'Los Angeles' }
        ],
        hotels: [
            { name: 'Crown Hotels', destination: 'Crown', brand: 'Crown' },
            { name: 'Accor Hotels Australia', destination: 'Accor', brand: 'Accor' },
            { name: 'Marriott Australia', destination: 'Marriott', brand: 'Marriott' },
            { name: 'Hilton Australia', destination: 'Hilton', brand: 'Hilton' },
            { name: 'InterContinental Australia', destination: 'InterContinental', brand: 'InterContinental' }
        ],
        villas: [
            { name: 'Villas in Byron Bay', destination: 'Byron Bay', type: 'villa' },
            { name: 'Villas in Gold Coast', destination: 'Gold Coast', type: 'villa' },
            { name: 'Villas in Port Douglas', destination: 'Port Douglas', type: 'villa' },
            { name: 'Villas in Noosa', destination: 'Noosa', type: 'villa' }
        ],
        airbnbs: [
            { name: 'Airbnbs in Sydney', destination: 'Sydney', type: 'airbnb' },
            { name: 'Airbnbs in Melbourne', destination: 'Melbourne', type: 'airbnb' },
            { name: 'Airbnbs in Gold Coast', destination: 'Gold Coast', type: 'airbnb' },
            { name: 'Airbnbs in Byron Bay', destination: 'Byron Bay', type: 'airbnb' },
            { name: 'Airbnbs in Cairns', destination: 'Cairns', type: 'airbnb' }
        ]
    }
};
