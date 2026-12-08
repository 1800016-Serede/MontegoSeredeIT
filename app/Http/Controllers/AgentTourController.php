<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tour;
use App\Models\Country;
use App\Models\Currency;
use App\Models\City;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AgentTourController extends AgentController
{
    /**
     * Display tour bookings for the agent
     */
    public function bookings()
    {
        $agent = $this->getCurrentAgent();
        $bookings = \App\Models\Booking::where('agent_id', $agent ? $agent->id : null)
            ->where('bookable_type', 'App\\Models\\Tour')
            ->with(['user', 'bookable'])
            ->latest()
            ->paginate(20);

        return view('agent-tour-booking', compact('bookings', 'agent'));
    }

    /**
     * Display the add tour form
     */
    public function create()
    {
        $agent = $this->getCurrentAgent();
        $countries = Country::orderBy('name')->get();
        $currencies = Currency::orderBy('code')->get();
        $cities = City::orderBy('name')->get();
        $tourTypes = Tour::getTourTypes();
        $intensityLevels = Tour::getIntensityLevels();
        $commonInclusions = Tour::getCommonInclusions();
        $commonExclusions = Tour::getCommonExclusions();
        
        return view('agent-add-tour', compact(
            'agent',
            'countries',
            'currencies',
            'cities',
            'tourTypes',
            'intensityLevels',
            'commonInclusions',
            'commonExclusions'
        ));
    }

    /**
     * Store a new tour
     */
    public function store(Request $request)
    {
        $request->validate([
            // Experience Identity
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:500',
            'tour_type' => 'required|string',
            'duration_value' => 'required|numeric|min:0.5|max:365',
            'duration_unit' => 'required|in:minutes,hours,days',
            'languages' => 'nullable|array',
            
            // Location & Logistics
            'city_name' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id',
            'meeting_point' => 'required|string|max:500',
            'meeting_point_lat' => 'nullable|numeric|between:-90,90',
            'meeting_point_lng' => 'nullable|numeric|between:-180,180',
            'pickup_available' => 'nullable|boolean',
            'pickup_areas' => 'nullable|string',
            'end_point' => 'nullable|string|max:500',
            
            // Pricing
            'adult_price' => 'required|numeric|min:0',
            'currency_id' => 'required|exists:currencies,id',
            'child_price' => 'nullable|numeric|min:0',
            'child_age_min' => 'nullable|integer|min:0|max:17',
            'child_age_max' => 'nullable|integer|min:1|max:17',
            'private_tour_price' => 'nullable|numeric|min:0',
            
            // Travelers
            'min_travelers' => 'required|integer|min:1|max:100',
            'max_travelers' => 'required|integer|min:1|max:500',
            
            // Policies
            'instant_confirmation' => 'nullable|boolean',
            'free_cancellation' => 'nullable|boolean',
            'cancellation_hours' => 'nullable|integer|min:0',
            
            // Physical
            'physical_intensity' => 'required|in:easy,moderate,strenuous,extreme',
            
            // Media
            'hero_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            
            // Contact
            'contact_phone' => 'required|string|max:50',
            'contact_email' => 'required|email|max:255',
        ]);

        $agent = $this->getCurrentAgent();

        $data = $request->except(['hero_image', 'gallery_images', 'itinerary_stops']);
        $data['agent_id'] = $agent->id;
        $data['is_manual'] = true;
        $data['is_active'] = true;
        
        // Set city/location
        $data['city'] = $request->city_name;
        $data['location'] = $request->city_name;
        
        // Handle city lookup/creation
        $city = City::where('name', $request->city_name)->first();
        if ($city) {
            $data['city_id'] = $city->id;
        }
        
        // Set price from adult_price
        $data['price'] = $request->adult_price;
        
        // Format duration
        $data['duration'] = $request->duration_value . ' ' . ucfirst($request->duration_unit);
        
        // Handle boolean fields
        $booleanFields = [
            'pickup_available',
            'ends_at_meeting_point',
            'infant_free',
            'private_tour_available',
            'instant_confirmation',
            'free_cancellation',
            'weather_dependent',
            'wheelchair_accessible',
            'stroller_accessible',
            'service_animals_allowed',
            'is_featured',
        ];
        
        foreach ($booleanFields as $field) {
            $data[$field] = $request->has($field) ? true : false;
        }
        
        // Handle arrays
        $data['languages'] = $request->input('languages', []);
        $data['inclusions'] = $request->input('inclusions', []);
        $data['exclusions'] = $request->input('exclusions', []);
        $data['what_to_bring'] = $request->input('what_to_bring', []);
        $data['available_days'] = $request->input('available_days', []);
        $data['departure_times'] = array_filter($request->input('departure_times', []));
        
        // Handle itinerary (repeater field)
        $itinerary = [];
        if ($request->has('itinerary_stops')) {
            foreach ($request->itinerary_stops as $index => $stop) {
                if (!empty($stop['name'])) {
                    $itinerary[] = [
                        'order' => $index + 1,
                        'name' => $stop['name'],
                        'description' => $stop['description'] ?? '',
                        'duration' => $stop['duration'] ?? '',
                        'admission_included' => isset($stop['admission_included']) ? true : false,
                    ];
                }
            }
        }
        $data['itinerary'] = $itinerary;
        
        // Handle hero image upload
        if ($request->hasFile('hero_image')) {
            $heroPath = $request->file('hero_image')->store('tours/hero', 'public');
            $data['hero_image'] = $heroPath;
            $data['image'] = 'storage/' . $heroPath;
        }
        
        // Handle gallery images upload
        if ($request->hasFile('gallery_images')) {
            $galleryPaths = [];
            foreach ($request->file('gallery_images') as $image) {
                $path = $image->store('tours/gallery', 'public');
                $galleryPaths[] = $path;
            }
            $data['gallery_images'] = $galleryPaths;
        }
        
        // Generate slug
        $data['slug'] = Str::slug($request->title ?: $request->name);
        
        Tour::create($data);

        return redirect()->route('agent.listings')->with('success', 'Tour/Experience added successfully!');
    }

    /**
     * Show form for editing a tour
     */
    public function edit($id)
    {
        $agent = $this->getCurrentAgent();
        $tour = Tour::where('id', $id)->where('agent_id', $agent->id)->firstOrFail();
        
        $countries = Country::orderBy('name')->get();
        $currencies = Currency::orderBy('code')->get();
        $cities = City::orderBy('name')->get();
        $tourTypes = Tour::getTourTypes();
        $intensityLevels = Tour::getIntensityLevels();
        $commonInclusions = Tour::getCommonInclusions();
        $commonExclusions = Tour::getCommonExclusions();
        
        return view('agent-edit-tour', compact(
            'agent',
            'tour',
            'countries',
            'currencies',
            'cities',
            'tourTypes',
            'intensityLevels',
            'commonInclusions',
            'commonExclusions'
        ));
    }

    /**
     * Update a tour
     */
    public function update(Request $request, $id)
    {
        $agent = $this->getCurrentAgent();
        $tour = Tour::where('id', $id)->where('agent_id', $agent->id)->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:500',
            'tour_type' => 'required|string',
            'duration_value' => 'required|numeric|min:0.5|max:365',
            'duration_unit' => 'required|in:minutes,hours,days',
            'city_name' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id',
            'meeting_point' => 'required|string|max:500',
            'adult_price' => 'required|numeric|min:0',
            'currency_id' => 'required|exists:currencies,id',
            'min_travelers' => 'required|integer|min:1|max:100',
            'max_travelers' => 'required|integer|min:1|max:500',
            'physical_intensity' => 'required|in:easy,moderate,strenuous,extreme',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'contact_phone' => 'required|string|max:50',
            'contact_email' => 'required|email|max:255',
        ]);

        $data = $request->except(['hero_image', 'gallery_images', 'itinerary_stops', '_token', '_method']);
        
        // Set city/location
        $data['city'] = $request->city_name;
        $data['location'] = $request->city_name;
        
        $city = City::where('name', $request->city_name)->first();
        if ($city) {
            $data['city_id'] = $city->id;
        }
        
        $data['price'] = $request->adult_price;
        $data['duration'] = $request->duration_value . ' ' . ucfirst($request->duration_unit);
        
        // Handle boolean fields
        $booleanFields = [
            'pickup_available',
            'ends_at_meeting_point',
            'infant_free',
            'private_tour_available',
            'instant_confirmation',
            'free_cancellation',
            'weather_dependent',
            'wheelchair_accessible',
            'stroller_accessible',
            'service_animals_allowed',
            'is_featured',
        ];
        
        foreach ($booleanFields as $field) {
            $data[$field] = $request->has($field) ? true : false;
        }
        
        // Handle arrays
        $data['languages'] = $request->input('languages', []);
        $data['inclusions'] = $request->input('inclusions', []);
        $data['exclusions'] = $request->input('exclusions', []);
        $data['what_to_bring'] = $request->input('what_to_bring', []);
        $data['available_days'] = $request->input('available_days', []);
        $data['departure_times'] = array_filter($request->input('departure_times', []));
        
        // Handle itinerary
        $itinerary = [];
        if ($request->has('itinerary_stops')) {
            foreach ($request->itinerary_stops as $index => $stop) {
                if (!empty($stop['name'])) {
                    $itinerary[] = [
                        'order' => $index + 1,
                        'name' => $stop['name'],
                        'description' => $stop['description'] ?? '',
                        'duration' => $stop['duration'] ?? '',
                        'admission_included' => isset($stop['admission_included']) ? true : false,
                    ];
                }
            }
        }
        $data['itinerary'] = $itinerary;
        
        // Handle hero image
        if ($request->hasFile('hero_image')) {
            // Delete old hero image
            if ($tour->hero_image) {
                Storage::disk('public')->delete($tour->hero_image);
            }
            
            $heroPath = $request->file('hero_image')->store('tours/hero', 'public');
            $data['hero_image'] = $heroPath;
            $data['image'] = 'storage/' . $heroPath;
        }
        
        // Handle gallery images
        if ($request->hasFile('gallery_images')) {
            // Delete old gallery images
            if ($tour->gallery_images) {
                foreach ($tour->gallery_images as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }
            
            $galleryPaths = [];
            foreach ($request->file('gallery_images') as $image) {
                $path = $image->store('tours/gallery', 'public');
                $galleryPaths[] = $path;
            }
            $data['gallery_images'] = $galleryPaths;
        }
        
        $tour->update($data);

        return redirect()->route('agent.listings')->with('success', 'Tour updated successfully!');
    }

    /**
     * Delete a tour
     */
    public function destroy($id)
    {
        $agent = $this->getCurrentAgent();
        $tour = Tour::where('id', $id)->where('agent_id', $agent->id)->firstOrFail();
        
        // Delete associated images
        if ($tour->hero_image) {
            Storage::disk('public')->delete($tour->hero_image);
        }
        
        if ($tour->gallery_images) {
            foreach ($tour->gallery_images as $image) {
                Storage::disk('public')->delete($image);
            }
        }
        
        $tour->delete();

        return redirect()->route('agent.listings')->with('success', 'Tour deleted successfully!');
    }
}
