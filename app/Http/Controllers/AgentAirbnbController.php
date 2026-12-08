<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Villa;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Airport;
use App\Models\City;
use Illuminate\Support\Str;

class AgentAirbnbController extends AgentController
{
    /**
     * Display Airbnb/rental bookings for the agent
     */
    public function bookings()
    {
        $agent = $this->getCurrentAgent();
        $bookings = \App\Models\Booking::where('agent_id', $agent ? $agent->id : null)
            ->where('bookable_type', 'App\\Models\\Villa')
            ->with(['user', 'bookable'])
            ->latest()
            ->paginate(20);

        return view('agent-airbnb-booking', compact('bookings', 'agent'));
    }

    /**
     * Display the add Airbnb form
     */
    public function create()
    {
        $agent = $this->getCurrentAgent();
        $countries = Country::orderBy('name')->get();
        $currencies = Currency::where('is_active', true)->orderBy('code')->get();
        $airports = Airport::where('is_active', true)->orderBy('city')->get();
        $cities = City::orderBy('name')->get();
        
        return view('agent-add-airbnb', compact('agent', 'countries', 'currencies', 'airports', 'cities'));
    }

    /**
     * Store a new Airbnb listing
     */
    public function store(Request $request)
    {
        $request->validate([
            // Basic Information
            'name' => 'required|string|max:255',
            'property_type' => 'required|string|in:apartment,house,villa,condo,loft,studio,cabin,cottage,bungalow,townhouse,guesthouse,farm_stay,boat,treehouse',
            'description' => 'required|string|min:100',
            'neighborhood_description' => 'nullable|string',
            'getting_around' => 'nullable|string',
            
            // Location
            'full_address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'country_id' => 'required|exists:countries,id',
            'postal_code' => 'nullable|string|max:20',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'nearest_airport_code' => 'nullable|string|max:10',
            
            // Property Details
            'max_guests' => 'required|integer|min:1|max:50',
            'bedrooms' => 'required|integer|min:0|max:50',
            'beds' => 'required|integer|min:1|max:100',
            'bathrooms' => 'required|numeric|min:0|max:50',
            'property_size' => 'nullable|integer|min:1',
            'property_size_unit' => 'nullable|in:sqft,sqm',
            
            // Media
            'featured_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'video_url' => 'nullable|url|max:500',
            
            // Pricing
            'price' => 'required|numeric|min:0',
            'currency_id' => 'required|exists:currencies,id',
            'cleaning_fee' => 'nullable|numeric|min:0',
            'service_fee_percent' => 'nullable|numeric|min:0|max:100',
            'security_deposit' => 'nullable|numeric|min:0',
            'minimum_nights' => 'required|integer|min:1|max:365',
            'maximum_nights' => 'nullable|integer|min:1|max:365',
            
            // Check-in/out
            'check_in_time' => 'nullable|date_format:H:i',
            'check_out_time' => 'nullable|date_format:H:i',
            
            // Amenities
            'amenities' => 'nullable|array',
            
            // Host Info
            'host_name' => 'nullable|string|max:100',
            'contact_email' => 'required|email|max:255',
            'contact_phone' => 'required|string|max:50',
            
            // Policies
            'cancellation_policy' => 'required|in:flexible,moderate,strict,non_refundable',
            'house_rules' => 'nullable|array',
            'pet_policy' => 'nullable|boolean',
            'smoking_policy' => 'nullable|boolean',
            'party_policy' => 'nullable|boolean',
            
            // Status
            'is_featured' => 'nullable|boolean',
            'instant_book' => 'nullable|boolean',
        ]);

        $agent = $this->getCurrentAgent();
        
        if (!$agent) {
            return redirect()->back()->with('error', 'Agent profile not found. Please complete your profile first.');
        }

        // Get country name
        $country = Country::find($request->country_id);

        $data = [
            'agent_id' => $agent->id,
            'is_manual' => true,
            'is_active' => $request->action !== 'draft',
            
            // Basic Information
            'name' => $request->name,
            'property_type' => $request->property_type,
            'description' => $request->description,
            'neighborhood_description' => $request->neighborhood_description,
            'getting_around' => $request->getting_around,
            
            // Location
            'full_address' => $request->full_address,
            'location' => $request->city . ', ' . ($country ? $country->name : ''),
            'city' => $request->city,
            'country' => $country ? $country->name : null,
            'country_id' => $request->country_id,
            'postal_code' => $request->postal_code,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'nearest_airport_code' => $request->nearest_airport_code,
            
            // Property Details
            'max_guests' => $request->max_guests,
            'bedrooms' => $request->bedrooms,
            'beds' => $request->beds,
            'bathrooms' => $request->bathrooms,
            'property_size' => $request->property_size,
            'property_size_unit' => $request->property_size_unit ?? 'sqft',
            
            // Media
            'video_url' => $request->video_url,
            
            // Pricing
            'price' => $request->price,
            'currency_id' => $request->currency_id,
            'cleaning_fee' => $request->cleaning_fee,
            'service_fee_percent' => $request->service_fee_percent,
            'security_deposit' => $request->security_deposit,
            'minimum_nights' => $request->minimum_nights,
            'maximum_nights' => $request->maximum_nights,
            
            // Check-in/out
            'check_in_time' => $request->check_in_time ?? '15:00',
            'check_out_time' => $request->check_out_time ?? '11:00',
            
            // Amenities
            'amenities' => $request->amenities ?? [],
            
            // Host Info
            'host_name' => $request->host_name ?? $agent->name,
            'contact_email' => $request->contact_email,
            'contact_phone' => $request->contact_phone,
            
            // Policies
            'cancellation_policy' => $request->cancellation_policy,
            'house_rules' => $request->house_rules ?? [],
            'pet_policy' => $request->pet_policy ?? false,
            'smoking_policy' => $request->smoking_policy ?? false,
            'party_policy' => $request->party_policy ?? false,
            
            // Status
            'is_featured' => $request->is_featured ?? false,
            'instant_book' => $request->instant_book ?? false,
        ];

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $featuredImage = $request->file('featured_image');
            $imageName = Str::slug($request->name) . '-' . time() . '.' . $featuredImage->extension();
            $featuredImage->move(public_path('build/img/villas'), $imageName);
            $data['featured_image'] = 'build/img/villas/' . $imageName;
            $data['image'] = 'build/img/villas/' . $imageName;
        }

        // Handle gallery images upload
        if ($request->hasFile('gallery_images')) {
            $galleryImages = [];
            foreach ($request->file('gallery_images') as $index => $image) {
                $galleryName = Str::slug($request->name) . '-gallery-' . ($index + 1) . '-' . time() . '.' . $image->extension();
                $image->move(public_path('build/img/villas'), $galleryName);
                $galleryImages[] = 'build/img/villas/' . $galleryName;
            }
            $data['images'] = $galleryImages;
        }

        Villa::create($data);

        $message = $request->action === 'draft' 
            ? 'Property saved as draft successfully!' 
            : 'Property published successfully!';

        return redirect()->route('agent.listings')->with('success', $message);
    }

    /**
     * Display the edit Airbnb form
     */
    public function edit($id)
    {
        $agent = $this->getCurrentAgent();
        $villa = Villa::where('agent_id', $agent->id)->findOrFail($id);
        $countries = Country::orderBy('name')->get();
        $currencies = Currency::where('is_active', true)->orderBy('code')->get();
        $airports = Airport::where('is_active', true)->orderBy('city')->get();
        
        return view('agent-edit-airbnb', compact('agent', 'villa', 'countries', 'currencies', 'airports'));
    }

    /**
     * Update the Airbnb listing
     */
    public function update(Request $request, $id)
    {
        $agent = $this->getCurrentAgent();
        $villa = Villa::where('agent_id', $agent->id)->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'property_type' => 'required|string|in:apartment,house,villa,condo,loft,studio,cabin,cottage,bungalow,townhouse,guesthouse,farm_stay,boat,treehouse',
            'description' => 'required|string|min:100',
            'full_address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'country_id' => 'required|exists:countries,id',
            'max_guests' => 'required|integer|min:1|max:50',
            'bedrooms' => 'required|integer|min:0|max:50',
            'beds' => 'required|integer|min:1|max:100',
            'bathrooms' => 'required|numeric|min:0|max:50',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'price' => 'required|numeric|min:0',
            'currency_id' => 'required|exists:currencies,id',
            'minimum_nights' => 'required|integer|min:1|max:365',
            'contact_email' => 'required|email|max:255',
            'contact_phone' => 'required|string|max:50',
            'cancellation_policy' => 'required|in:flexible,moderate,strict,non_refundable',
        ]);

        $country = Country::find($request->country_id);

        $data = $request->except(['featured_image', 'gallery_images', '_token', '_method', 'action']);
        $data['country'] = $country ? $country->name : null;
        $data['location'] = $request->city . ', ' . ($country ? $country->name : '');
        $data['is_active'] = $request->action !== 'draft';

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            if ($villa->featured_image && file_exists(public_path($villa->featured_image))) {
                unlink(public_path($villa->featured_image));
            }
            
            $featuredImage = $request->file('featured_image');
            $imageName = Str::slug($request->name) . '-' . time() . '.' . $featuredImage->extension();
            $featuredImage->move(public_path('build/img/villas'), $imageName);
            $data['featured_image'] = 'build/img/villas/' . $imageName;
            $data['image'] = 'build/img/villas/' . $imageName;
        }

        // Handle gallery images upload
        if ($request->hasFile('gallery_images')) {
            $galleryImages = $villa->images ?? [];
            foreach ($request->file('gallery_images') as $index => $image) {
                $galleryName = Str::slug($request->name) . '-gallery-' . count($galleryImages) . '-' . time() . '.' . $image->extension();
                $image->move(public_path('build/img/villas'), $galleryName);
                $galleryImages[] = 'build/img/villas/' . $galleryName;
            }
            $data['images'] = $galleryImages;
        }

        $villa->update($data);

        return redirect()->route('agent.listings')->with('success', 'Property updated successfully!');
    }

    /**
     * Delete an Airbnb listing
     */
    public function destroy($id)
    {
        $agent = $this->getCurrentAgent();
        $villa = Villa::where('agent_id', $agent->id)->findOrFail($id);

        // Delete images
        if ($villa->featured_image && file_exists(public_path($villa->featured_image))) {
            unlink(public_path($villa->featured_image));
        }
        if ($villa->images) {
            foreach ($villa->images as $image) {
                if (file_exists(public_path($image))) {
                    unlink(public_path($image));
                }
            }
        }

        $villa->delete();

        return redirect()->route('agent.listings')->with('success', 'Property deleted successfully!');
    }
}
