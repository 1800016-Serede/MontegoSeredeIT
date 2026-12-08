<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Airport;
use App\Models\City;
use Illuminate\Support\Facades\Storage;

class AgentCarController extends AgentController
{
    /**
     * Display car bookings for the agent
     */
    public function bookings()
    {
        $agent = $this->getCurrentAgent();
        $bookings = \App\Models\Booking::where('agent_id', $agent ? $agent->id : null)
            ->where('bookable_type', 'App\\Models\\Car')
            ->with(['user', 'bookable'])
            ->latest()
            ->paginate(20);

        return view('agent-car-booking', compact('bookings', 'agent'));
    }

    /**
     * Display the add car form
     */
    public function create()
    {
        $agent = $this->getCurrentAgent();
        $countries = Country::orderBy('name')->get();
        $currencies = Currency::where('is_active', true)->orderBy('code')->get();
        $airports = Airport::where('is_active', true)->orderBy('city')->get();
        $cities = City::orderBy('name')->get();
        $categories = Car::getCategoryOptions();
        
        return view('agent-add-car', compact('agent', 'countries', 'currencies', 'airports', 'cities', 'categories'));
    }

    /**
     * Store a new car
     */
    public function store(Request $request)
    {
        $request->validate([
            // Vehicle Specifications
            'make' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'car_category' => 'required|string|in:economy,compact,midsize,fullsize,luxury,premium,suv,suv_4x4,van,minibus,pickup,convertible',
            'year' => 'required|integer|min:1990|max:' . (date('Y') + 1),
            'transmission' => 'required|string|in:automatic,manual',
            'fuel_type' => 'required|string|in:petrol,diesel,hybrid,electric',
            'engine_capacity_cc' => 'nullable|integer|min:500|max:10000',
            'color' => 'nullable|string|max:50',
            
            // Capacity
            'seats' => 'required|integer|min:2|max:50',
            'doors' => 'required|integer|in:2,3,4,5',
            'large_bags' => 'nullable|integer|min:0|max:10',
            'small_bags' => 'nullable|integer|min:0|max:10',
            'amenities' => 'nullable|array',
            
            // Location
            'city_name' => 'required|string|max:100',
            'country_id' => 'required|exists:countries,id',
            'branch_name' => 'required|string|max:200',
            'branch_address' => 'nullable|string|max:500',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'nearest_airport_code' => 'nullable|string|max:10',
            'airport_pickup' => 'nullable|boolean',
            'hotel_delivery' => 'nullable|boolean',
            
            // Pricing
            'daily_rate' => 'required|numeric|min:0',
            'currency_id' => 'required|exists:currencies,id',
            'weekly_rate' => 'nullable|numeric|min:0',
            'monthly_rate' => 'nullable|numeric|min:0',
            'weekly_discount_percent' => 'nullable|numeric|min:0|max:100',
            'monthly_discount_percent' => 'nullable|numeric|min:0|max:100',
            'security_deposit' => 'nullable|numeric|min:0',
            'deposit_currency' => 'nullable|string|max:3',
            'mpesa_deposit_accepted' => 'nullable|boolean',
            
            // Mileage & Policies
            'mileage_policy' => 'required|string|in:unlimited,limited',
            'daily_mileage_limit' => 'nullable|integer|min:50|max:1000',
            'excess_mileage_rate' => 'nullable|numeric|min:0',
            'minimum_rental_days' => 'nullable|integer|min:1|max:30',
            'minimum_driver_age' => 'nullable|integer|min:18|max:70',
            'minimum_license_years' => 'nullable|integer|min:0|max:10',
            
            // Chauffeur Options
            'chauffeur_available' => 'nullable|boolean',
            'chauffeur_daily_rate' => 'nullable|numeric|min:0',
            'self_drive_available' => 'nullable|boolean',
            'cross_border_allowed' => 'nullable|boolean',
            'allowed_countries' => 'nullable|array',
            
            // Documentation
            'license_plate' => 'nullable|string|max:20',
            'vin_number' => 'nullable|string|max:50',
            'insurance_provider' => 'nullable|string|max:100',
            'insurance_policy_number' => 'nullable|string|max:100',
            'insurance_expiry' => 'nullable|date|after:today',
            'inspection_expiry' => 'nullable|date|after:today',
            'insurance_type' => 'nullable|string|in:basic,comprehensive,full_coverage',
            
            // Media
            'featured_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'exterior_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'interior_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'video_url' => 'nullable|url|max:500',
            
            // Contact & Terms
            'description' => 'nullable|string|max:5000',
            'rental_terms' => 'nullable|string|max:5000',
            'pickup_instructions' => 'nullable|string|max:2000',
            'contact_phone' => 'required|string|max:20',
            'contact_email' => 'required|email|max:100',
            'contact_whatsapp' => 'nullable|string|max:20',
        ]);

        $agent = $this->getCurrentAgent();

        $data = $request->except(['featured_image', 'exterior_images', 'interior_images']);
        $data['agent_id'] = $agent->id;
        $data['is_manual'] = true;
        $data['is_active'] = true;
        $data['availability_status'] = 'available';
        
        // Generate name from make/model
        $data['name'] = $request->make . ' ' . $request->model;
        $data['location'] = $request->city_name;
        $data['price_per_day'] = $request->daily_rate; // For compatibility
        
        // Handle boolean fields
        $data['airport_pickup'] = $request->has('airport_pickup');
        $data['hotel_delivery'] = $request->has('hotel_delivery');
        $data['mpesa_deposit_accepted'] = $request->has('mpesa_deposit_accepted');
        $data['chauffeur_available'] = $request->has('chauffeur_available');
        $data['self_drive_available'] = $request->has('self_drive_available') || !$request->has('chauffeur_available');
        $data['cross_border_allowed'] = $request->has('cross_border_allowed');
        $data['is_featured'] = $request->has('is_featured');
        
        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('cars', 'public');
            $data['featured_image'] = $path;
            $data['image'] = $path; // For compatibility
        }

        // Handle exterior images
        if ($request->hasFile('exterior_images')) {
            $exteriorImages = [];
            foreach ($request->file('exterior_images') as $image) {
                $exteriorImages[] = $image->store('cars/exterior', 'public');
            }
            $data['exterior_images'] = $exteriorImages;
        }

        // Handle interior images
        if ($request->hasFile('interior_images')) {
            $interiorImages = [];
            foreach ($request->file('interior_images') as $image) {
                $interiorImages[] = $image->store('cars/interior', 'public');
            }
            $data['interior_images'] = $interiorImages;
        }

        // Combine images for legacy support
        $allImages = array_merge(
            $data['exterior_images'] ?? [],
            $data['interior_images'] ?? []
        );
        if (!empty($allImages)) {
            $data['images'] = $allImages;
        }

        // Generate SIPP code
        $car = new Car($data);
        $data['sipp_code'] = $car->generateSippCode();

        Car::create($data);

        return redirect()->route('agent.listings')->with('success', 'Car added successfully!');
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $agent = $this->getCurrentAgent();
        $car = Car::where('agent_id', $agent->id)->findOrFail($id);
        $countries = Country::orderBy('name')->get();
        $currencies = Currency::where('is_active', true)->orderBy('code')->get();
        $airports = Airport::where('is_active', true)->orderBy('city')->get();
        $cities = City::orderBy('name')->get();
        $categories = Car::getCategoryOptions();
        
        return view('agent-edit-car', compact('agent', 'car', 'countries', 'currencies', 'airports', 'cities', 'categories'));
    }

    /**
     * Update an existing car
     */
    public function update(Request $request, $id)
    {
        $agent = $this->getCurrentAgent();
        $car = Car::where('agent_id', $agent->id)->findOrFail($id);

        $request->validate([
            'make' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'car_category' => 'required|string|in:economy,compact,midsize,fullsize,luxury,premium,suv,suv_4x4,van,minibus,pickup,convertible',
            'year' => 'required|integer|min:1990|max:' . (date('Y') + 1),
            'transmission' => 'required|string|in:automatic,manual',
            'fuel_type' => 'required|string|in:petrol,diesel,hybrid,electric',
            'seats' => 'required|integer|min:2|max:50',
            'doors' => 'required|integer|in:2,3,4,5',
            'city_name' => 'required|string|max:100',
            'country_id' => 'required|exists:countries,id',
            'branch_name' => 'required|string|max:200',
            'daily_rate' => 'required|numeric|min:0',
            'currency_id' => 'required|exists:currencies,id',
            'mileage_policy' => 'required|string|in:unlimited,limited',
            'contact_phone' => 'required|string|max:20',
            'contact_email' => 'required|email|max:100',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $data = $request->except(['featured_image', 'exterior_images', 'interior_images', '_token', '_method']);
        
        // Handle boolean fields
        $data['airport_pickup'] = $request->has('airport_pickup');
        $data['hotel_delivery'] = $request->has('hotel_delivery');
        $data['mpesa_deposit_accepted'] = $request->has('mpesa_deposit_accepted');
        $data['chauffeur_available'] = $request->has('chauffeur_available');
        $data['self_drive_available'] = $request->has('self_drive_available');
        $data['cross_border_allowed'] = $request->has('cross_border_allowed');
        $data['is_featured'] = $request->has('is_featured');
        $data['is_active'] = $request->has('is_active');
        
        // Update name and location
        $data['name'] = $request->make . ' ' . $request->model;
        $data['location'] = $request->city_name;
        $data['price_per_day'] = $request->daily_rate;

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($car->featured_image) {
                Storage::disk('public')->delete($car->featured_image);
            }
            $path = $request->file('featured_image')->store('cars', 'public');
            $data['featured_image'] = $path;
            $data['image'] = $path;
        }

        // Handle exterior images
        if ($request->hasFile('exterior_images')) {
            // Delete old images
            if ($car->exterior_images) {
                foreach ($car->exterior_images as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }
            $exteriorImages = [];
            foreach ($request->file('exterior_images') as $image) {
                $exteriorImages[] = $image->store('cars/exterior', 'public');
            }
            $data['exterior_images'] = $exteriorImages;
        }

        // Handle interior images
        if ($request->hasFile('interior_images')) {
            if ($car->interior_images) {
                foreach ($car->interior_images as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }
            $interiorImages = [];
            foreach ($request->file('interior_images') as $image) {
                $interiorImages[] = $image->store('cars/interior', 'public');
            }
            $data['interior_images'] = $interiorImages;
        }

        $car->update($data);
        
        // Update SIPP code
        $car->update(['sipp_code' => $car->generateSippCode()]);

        return redirect()->route('agent.listings')->with('success', 'Car updated successfully!');
    }

    /**
     * Delete a car
     */
    public function destroy($id)
    {
        $agent = $this->getCurrentAgent();
        $car = Car::where('agent_id', $agent->id)->findOrFail($id);

        // Delete images
        if ($car->featured_image) {
            Storage::disk('public')->delete($car->featured_image);
        }
        if ($car->exterior_images) {
            foreach ($car->exterior_images as $image) {
                Storage::disk('public')->delete($image);
            }
        }
        if ($car->interior_images) {
            foreach ($car->interior_images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $car->delete();

        return redirect()->route('agent.listings')->with('success', 'Car deleted successfully!');
    }
}
