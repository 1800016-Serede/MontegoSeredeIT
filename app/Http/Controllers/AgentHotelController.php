<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hotel;
use App\Models\Agent;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Airport;
use App\Models\City;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AgentHotelController extends AgentController
{
    /**
     * Display hotel bookings for the agent
     */
    public function bookings()
    {
        $agent = $this->getCurrentAgent();
        $bookings = \App\Models\Booking::where('agent_id', $agent ? $agent->id : null)
            ->where('bookable_type', 'App\\Models\\Hotel')
            ->with(['user', 'bookable'])
            ->latest()
            ->paginate(20);

        return view('agent-hotel-booking', compact('bookings', 'agent'));
    }

    /**
     * Display the add hotel form
     */
    public function create()
    {
        $agent = $this->getCurrentAgent();
        $countries = Country::orderBy('name')->get();
        $currencies = Currency::where('is_active', true)->orderBy('code')->get();
        $airports = Airport::where('is_active', true)->orderBy('city')->get();
        $cities = City::orderBy('name')->get();
        
        return view('agent-add-hotel', compact('agent', 'countries', 'currencies', 'airports', 'cities'));
    }

    /**
     * Store a new hotel
     */
    public function store(Request $request)
    {
        $request->validate([
            // Basic Information
            'name' => 'required|string|max:255',
            'hotel_type' => 'required|string|in:hotel,resort,boutique,business,budget,apartment,lodge,guesthouse',
            'stars' => 'required|integer|min:1|max:5',
            'brand_chain' => 'nullable|string|max:100',
            'total_rooms' => 'nullable|integer|min:1',
            'description' => 'required|string|min:50',
            
            // Location
            'full_address' => 'required|string|max:500',
            'city_name' => 'required|string|max:100',
            'country_id' => 'required|exists:countries,id',
            'postal_code' => 'nullable|string|max:20',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'nearest_airport_code' => 'required|string|max:10',
            'location' => 'nullable|string|max:255',
            
            // Media
            'featured_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'video_url' => 'nullable|url|max:500',
            
            // Pricing
            'price_per_night' => 'required|numeric|min:0',
            'currency_id' => 'required|exists:currencies,id',
            'minimum_nights' => 'nullable|integer|min:1|max:30',
            'check_in_time' => 'nullable|date_format:H:i',
            'check_out_time' => 'nullable|date_format:H:i',
            
            // Room types
            'room_types' => 'nullable|array',
            'room_types.*.name' => 'nullable|string|max:100',
            'room_types.*.capacity_adults' => 'nullable|integer|min:1|max:10',
            'room_types.*.capacity_children' => 'nullable|integer|min:0|max:10',
            'room_types.*.price' => 'nullable|numeric|min:0',
            
            // Amenities
            'property_amenities' => 'nullable|array',
            'room_amenities' => 'nullable|array',
            
            // Contact & Policies
            'contact_email' => 'required|email|max:255',
            'contact_phone' => 'required|string|max:50',
            'website_url' => 'nullable|url|max:500',
            'cancellation_policy' => 'required|in:flexible,moderate,strict,non_refundable',
            'pet_policy' => 'nullable|boolean',
            'smoking_policy' => 'nullable|boolean',
            
            // Status
            'is_featured' => 'nullable|boolean',
        ]);

        $agent = $this->getCurrentAgent();
        
        if (!$agent) {
            return redirect()->back()->with('error', 'Agent profile not found. Please complete your profile first.');
        }

        // Get country name for the country field
        $country = Country::find($request->country_id);

        $data = [
            'agent_id' => $agent->id,
            'is_manual' => true,
            'is_active' => $request->action !== 'draft',
            
            // Basic Information
            'name' => $request->name,
            'hotel_type' => $request->hotel_type,
            'stars' => $request->stars,
            'brand_chain' => $request->brand_chain,
            'total_rooms' => $request->total_rooms,
            'description' => $request->description,
            
            // Location
            'full_address' => $request->full_address,
            'location' => $request->location ?? $request->city_name,
            'city_name' => $request->city_name,
            'country' => $country ? $country->name : null,
            'country_id' => $request->country_id,
            'postal_code' => $request->postal_code,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'nearest_airport_code' => $request->nearest_airport_code,
            
            // Media
            'video_url' => $request->video_url,
            
            // Pricing
            'price_per_night' => $request->price_per_night,
            'price' => $request->price_per_night, // Also set price field
            'currency_id' => $request->currency_id,
            'minimum_nights' => $request->minimum_nights ?? 1,
            'check_in_time' => $request->check_in_time ?? '14:00',
            'check_out_time' => $request->check_out_time ?? '10:00',
            
            // Amenities
            'property_amenities' => $request->property_amenities ?? [],
            'room_amenities' => $request->room_amenities ?? [],
            'amenities' => array_merge($request->property_amenities ?? [], $request->room_amenities ?? []),
            
            // Contact & Policies
            'contact_email' => $request->contact_email,
            'contact_phone' => $request->contact_phone,
            'website_url' => $request->website_url,
            'cancellation_policy' => $request->cancellation_policy,
            'pet_policy' => $request->pet_policy ?? false,
            'smoking_policy' => $request->smoking_policy ?? false,
            
            // Status
            'is_featured' => $request->is_featured ?? false,
        ];

        // Process room types - filter out empty entries
        if ($request->room_types) {
            $roomTypes = array_filter($request->room_types, function($room) {
                return !empty($room['name']);
            });
            $data['room_types'] = array_values($roomTypes);
        }

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $featuredImage = $request->file('featured_image');
            $imageName = Str::slug($request->name) . '-' . time() . '.' . $featuredImage->extension();
            $featuredImage->move(public_path('build/img/hotels'), $imageName);
            $data['featured_image'] = 'build/img/hotels/' . $imageName;
            $data['image'] = 'build/img/hotels/' . $imageName; // Also set legacy image field
        }

        // Handle gallery images upload
        if ($request->hasFile('gallery_images')) {
            $galleryImages = [];
            foreach ($request->file('gallery_images') as $index => $image) {
                $galleryName = Str::slug($request->name) . '-gallery-' . ($index + 1) . '-' . time() . '.' . $image->extension();
                $image->move(public_path('build/img/hotels'), $galleryName);
                $galleryImages[] = 'build/img/hotels/' . $galleryName;
            }
            $data['images'] = $galleryImages;
        }

        Hotel::create($data);

        $message = $request->action === 'draft' 
            ? 'Hotel saved as draft successfully!' 
            : 'Hotel published successfully!';

        return redirect()->route('agent.listings')->with('success', $message);
    }

    /**
     * Display the edit hotel form
     */
    public function edit($id)
    {
        $agent = $this->getCurrentAgent();
        $hotel = Hotel::where('agent_id', $agent->id)->findOrFail($id);
        $countries = Country::orderBy('name')->get();
        $currencies = Currency::where('is_active', true)->orderBy('code')->get();
        $airports = Airport::where('is_active', true)->orderBy('city')->get();
        
        return view('agent-edit-hotel', compact('agent', 'hotel', 'countries', 'currencies', 'airports'));
    }

    /**
     * Update the hotel
     */
    public function update(Request $request, $id)
    {
        $agent = $this->getCurrentAgent();
        $hotel = Hotel::where('agent_id', $agent->id)->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'hotel_type' => 'required|string|in:hotel,resort,boutique,business,budget,apartment,lodge,guesthouse',
            'stars' => 'required|integer|min:1|max:5',
            'description' => 'required|string|min:50',
            'full_address' => 'required|string|max:500',
            'city_name' => 'required|string|max:100',
            'country_id' => 'required|exists:countries,id',
            'nearest_airport_code' => 'required|string|max:10',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'price_per_night' => 'required|numeric|min:0',
            'currency_id' => 'required|exists:currencies,id',
            'contact_email' => 'required|email|max:255',
            'contact_phone' => 'required|string|max:50',
            'cancellation_policy' => 'required|in:flexible,moderate,strict,non_refundable',
        ]);

        $country = Country::find($request->country_id);

        $data = $request->except(['featured_image', 'gallery_images', '_token', '_method', 'action']);
        $data['country'] = $country ? $country->name : null;
        $data['location'] = $request->location ?? $request->city_name;
        $data['price'] = $request->price_per_night;
        $data['amenities'] = array_merge($request->property_amenities ?? [], $request->room_amenities ?? []);
        $data['is_active'] = $request->action !== 'draft';

        // Process room types
        if ($request->room_types) {
            $roomTypes = array_filter($request->room_types, function($room) {
                return !empty($room['name']);
            });
            $data['room_types'] = array_values($roomTypes);
        }

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($hotel->featured_image && file_exists(public_path($hotel->featured_image))) {
                unlink(public_path($hotel->featured_image));
            }
            
            $featuredImage = $request->file('featured_image');
            $imageName = Str::slug($request->name) . '-' . time() . '.' . $featuredImage->extension();
            $featuredImage->move(public_path('build/img/hotels'), $imageName);
            $data['featured_image'] = 'build/img/hotels/' . $imageName;
            $data['image'] = 'build/img/hotels/' . $imageName;
        }

        // Handle gallery images upload
        if ($request->hasFile('gallery_images')) {
            $galleryImages = $hotel->images ?? [];
            foreach ($request->file('gallery_images') as $index => $image) {
                $galleryName = Str::slug($request->name) . '-gallery-' . count($galleryImages) . '-' . time() . '.' . $image->extension();
                $image->move(public_path('build/img/hotels'), $galleryName);
                $galleryImages[] = 'build/img/hotels/' . $galleryName;
            }
            $data['images'] = $galleryImages;
        }

        $hotel->update($data);

        return redirect()->route('agent.listings')->with('success', 'Hotel updated successfully!');
    }

    /**
     * Delete a hotel
     */
    public function destroy($id)
    {
        $agent = $this->getCurrentAgent();
        $hotel = Hotel::where('agent_id', $agent->id)->findOrFail($id);

        // Delete images
        if ($hotel->featured_image && file_exists(public_path($hotel->featured_image))) {
            unlink(public_path($hotel->featured_image));
        }
        if ($hotel->images) {
            foreach ($hotel->images as $image) {
                if (file_exists(public_path($image))) {
                    unlink(public_path($image));
                }
            }
        }

        $hotel->delete();

        return redirect()->route('agent.listings')->with('success', 'Hotel deleted successfully!');
    }
}
