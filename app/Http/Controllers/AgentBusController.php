<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bus;
use App\Models\Country;
use App\Models\Currency;
use App\Models\City;
use Illuminate\Support\Facades\Storage;

class AgentBusController extends AgentController
{
    /**
     * Display bus bookings for the agent
     */
    public function bookings()
    {
        $agent = $this->getCurrentAgent();
        $bookings = \App\Models\Booking::where('agent_id', $agent ? $agent->id : null)
            ->where('bookable_type', 'App\\Models\\Bus')
            ->with(['user', 'bookable'])
            ->latest()
            ->paginate(20);

        return view('agent-bus-booking', compact('bookings', 'agent'));
    }

    /**
     * Display the add bus form
     */
    public function create()
    {
        $agent = $this->getCurrentAgent();
        $countries = Country::orderBy('name')->get();
        $currencies = Currency::orderBy('code')->get();
        $cities = City::orderBy('name')->get();
        $busTypes = Bus::getBusTypes();
        $seatLayouts = Bus::getSeatLayouts();
        $commonAmenities = Bus::getCommonAmenities();
        
        return view('agent-add-bus', compact(
            'agent',
            'countries',
            'currencies',
            'cities',
            'busTypes',
            'seatLayouts',
            'commonAmenities'
        ));
    }

    /**
     * Store a new bus
     */
    public function store(Request $request)
    {
        $request->validate([
            // Vehicle & Operator
            'operator_name' => 'required|string|max:255',
            'bus_type' => 'required|string',
            'plate_number' => 'nullable|string|max:50',
            'amenities' => 'nullable|array',
            
            // Route
            'origin_city' => 'required|string|max:255',
            'origin_country_id' => 'required|exists:countries,id',
            'destination_city' => 'required|string|max:255',
            'destination_country_id' => 'required|exists:countries,id',
            'distance_km' => 'nullable|numeric|min:0',
            
            // Schedule
            'departure_time' => 'required|date_format:H:i',
            'arrival_time' => 'required|date_format:H:i',
            'days_of_operation' => 'required|array|min:1',
            'checkin_policy' => 'nullable|string|max:255',
            
            // Pricing
            'price' => 'required|numeric|min:0',
            'currency_id' => 'required|exists:currencies,id',
            'vip_price' => 'nullable|numeric|min:0',
            'child_price' => 'nullable|numeric|min:0',
            
            // Seats
            'total_seats' => 'required|integer|min:1|max:200',
            'seat_layout' => 'required|string',
            'vip_seats' => 'nullable|integer|min:0',
            
            // Luggage
            'free_luggage_kg' => 'nullable|integer|min:0|max:100',
            'extra_luggage_rate' => 'nullable|numeric|min:0',
            
            // Payment
            'mpesa_till_number' => 'nullable|string|max:50',
            'mpesa_paybill' => 'nullable|string|max:50',
            
            // Contact
            'contact_phone' => 'required|string|max:50',
            'contact_email' => 'required|email|max:255',
            
            // Images
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'interior_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'exterior_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $agent = $this->getCurrentAgent();

        $data = $request->except(['image', 'interior_images', 'exterior_images', 'boarding_stops', 'dropoff_stops']);
        $data['agent_id'] = $agent->id;
        $data['is_manual'] = true;
        $data['is_active'] = true;
        
        // Set route_from and route_to for backward compatibility
        $data['route_from'] = $request->origin_city;
        $data['route_to'] = $request->destination_city;
        
        // Generate name from operator and route
        $data['name'] = $request->operator_name . ' - ' . $request->origin_city . ' to ' . $request->destination_city;
        $data['operator'] = $request->operator_name;
        
        // Handle city IDs
        $originCity = City::where('name', $request->origin_city)->first();
        if ($originCity) {
            $data['origin_city_id'] = $originCity->id;
        }
        
        $destCity = City::where('name', $request->destination_city)->first();
        if ($destCity) {
            $data['destination_city_id'] = $destCity->id;
        }
        
        // Get currency code
        $currency = Currency::find($request->currency_id);
        if ($currency) {
            $data['currency_code'] = $currency->code;
        }
        
        // Handle boolean fields
        $booleanFields = ['use_global_gateway', 'is_featured'];
        foreach ($booleanFields as $field) {
            $data[$field] = $request->has($field) ? true : false;
        }
        
        // Handle arrays
        $data['amenities'] = $request->input('amenities', []);
        $data['days_of_operation'] = $request->input('days_of_operation', []);
        
        // Handle boarding points (repeater field)
        $boardingPoints = [];
        if ($request->has('boarding_stops')) {
            foreach ($request->boarding_stops as $index => $stop) {
                if (!empty($stop['name'])) {
                    $boardingPoints[] = [
                        'order' => $index + 1,
                        'name' => $stop['name'],
                        'address' => $stop['address'] ?? '',
                        'time' => $stop['time'] ?? '',
                    ];
                }
            }
        }
        $data['boarding_points'] = $boardingPoints;
        
        // Handle drop-off points (repeater field)
        $dropoffPoints = [];
        if ($request->has('dropoff_stops')) {
            foreach ($request->dropoff_stops as $index => $stop) {
                if (!empty($stop['name'])) {
                    $dropoffPoints[] = [
                        'order' => $index + 1,
                        'name' => $stop['name'],
                        'address' => $stop['address'] ?? '',
                        'time' => $stop['time'] ?? '',
                    ];
                }
            }
        }
        $data['dropoff_points'] = $dropoffPoints;
        
        // Generate seat map
        $rows = ceil($request->total_seats / ($request->seat_layout == '2x2' ? 4 : ($request->seat_layout == '2x1' ? 3 : 4)));
        $data['seat_rows'] = $rows;
        $data['seat_map'] = Bus::generateSeatMap($request->seat_layout, $rows);
        
        // Calculate duration
        if ($request->departure_time && $request->arrival_time) {
            $departure = \Carbon\Carbon::parse($request->departure_time);
            $arrival = \Carbon\Carbon::parse($request->arrival_time);
            if ($arrival->lt($departure)) {
                $arrival->addDay();
            }
            $data['duration_minutes'] = $departure->diffInMinutes($arrival);
            $data['duration_hours'] = round($departure->diffInHours($arrival, true), 2);
        }
        
        // Set available seats
        $data['available_seats'] = $request->total_seats;
        
        // Handle main image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('buses/main', 'public');
            $data['image'] = 'storage/' . $imagePath;
        }
        
        // Handle interior images
        if ($request->hasFile('interior_images')) {
            $interiorPaths = [];
            foreach ($request->file('interior_images') as $image) {
                $path = $image->store('buses/interior', 'public');
                $interiorPaths[] = $path;
            }
            $data['interior_images'] = $interiorPaths;
        }
        
        // Handle exterior images
        if ($request->hasFile('exterior_images')) {
            $exteriorPaths = [];
            foreach ($request->file('exterior_images') as $image) {
                $path = $image->store('buses/exterior', 'public');
                $exteriorPaths[] = $path;
            }
            $data['exterior_images'] = $exteriorPaths;
        }
        
        Bus::create($data);

        return redirect()->route('agent.listings')->with('success', 'Bus route added successfully!');
    }

    /**
     * Show form for editing a bus
     */
    public function edit($id)
    {
        $agent = $this->getCurrentAgent();
        $bus = Bus::where('id', $id)->where('agent_id', $agent->id)->firstOrFail();
        
        $countries = Country::orderBy('name')->get();
        $currencies = Currency::orderBy('code')->get();
        $cities = City::orderBy('name')->get();
        $busTypes = Bus::getBusTypes();
        $seatLayouts = Bus::getSeatLayouts();
        $commonAmenities = Bus::getCommonAmenities();
        
        return view('agent-edit-bus', compact(
            'agent',
            'bus',
            'countries',
            'currencies',
            'cities',
            'busTypes',
            'seatLayouts',
            'commonAmenities'
        ));
    }

    /**
     * Update a bus
     */
    public function update(Request $request, $id)
    {
        $agent = $this->getCurrentAgent();
        $bus = Bus::where('id', $id)->where('agent_id', $agent->id)->firstOrFail();

        $request->validate([
            'operator_name' => 'required|string|max:255',
            'bus_type' => 'required|string',
            'origin_city' => 'required|string|max:255',
            'origin_country_id' => 'required|exists:countries,id',
            'destination_city' => 'required|string|max:255',
            'destination_country_id' => 'required|exists:countries,id',
            'departure_time' => 'required|date_format:H:i',
            'arrival_time' => 'required|date_format:H:i',
            'days_of_operation' => 'required|array|min:1',
            'price' => 'required|numeric|min:0',
            'currency_id' => 'required|exists:currencies,id',
            'total_seats' => 'required|integer|min:1|max:200',
            'seat_layout' => 'required|string',
            'contact_phone' => 'required|string|max:50',
            'contact_email' => 'required|email|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $data = $request->except(['image', 'interior_images', 'exterior_images', 'boarding_stops', 'dropoff_stops', '_token', '_method']);
        
        // Set route fields
        $data['route_from'] = $request->origin_city;
        $data['route_to'] = $request->destination_city;
        $data['name'] = $request->operator_name . ' - ' . $request->origin_city . ' to ' . $request->destination_city;
        $data['operator'] = $request->operator_name;
        
        // Handle city IDs
        $originCity = City::where('name', $request->origin_city)->first();
        if ($originCity) {
            $data['origin_city_id'] = $originCity->id;
        }
        
        $destCity = City::where('name', $request->destination_city)->first();
        if ($destCity) {
            $data['destination_city_id'] = $destCity->id;
        }
        
        // Get currency code
        $currency = Currency::find($request->currency_id);
        if ($currency) {
            $data['currency_code'] = $currency->code;
        }
        
        // Handle booleans
        $booleanFields = ['use_global_gateway', 'is_featured'];
        foreach ($booleanFields as $field) {
            $data[$field] = $request->has($field) ? true : false;
        }
        
        // Handle arrays
        $data['amenities'] = $request->input('amenities', []);
        $data['days_of_operation'] = $request->input('days_of_operation', []);
        
        // Handle boarding points
        $boardingPoints = [];
        if ($request->has('boarding_stops')) {
            foreach ($request->boarding_stops as $index => $stop) {
                if (!empty($stop['name'])) {
                    $boardingPoints[] = [
                        'order' => $index + 1,
                        'name' => $stop['name'],
                        'address' => $stop['address'] ?? '',
                        'time' => $stop['time'] ?? '',
                    ];
                }
            }
        }
        $data['boarding_points'] = $boardingPoints;
        
        // Handle drop-off points
        $dropoffPoints = [];
        if ($request->has('dropoff_stops')) {
            foreach ($request->dropoff_stops as $index => $stop) {
                if (!empty($stop['name'])) {
                    $dropoffPoints[] = [
                        'order' => $index + 1,
                        'name' => $stop['name'],
                        'address' => $stop['address'] ?? '',
                        'time' => $stop['time'] ?? '',
                    ];
                }
            }
        }
        $data['dropoff_points'] = $dropoffPoints;
        
        // Update seat map if layout changed
        if ($request->seat_layout != $bus->seat_layout || $request->total_seats != $bus->total_seats) {
            $rows = ceil($request->total_seats / ($request->seat_layout == '2x2' ? 4 : ($request->seat_layout == '2x1' ? 3 : 4)));
            $data['seat_rows'] = $rows;
            $data['seat_map'] = Bus::generateSeatMap($request->seat_layout, $rows);
        }
        
        // Calculate duration
        if ($request->departure_time && $request->arrival_time) {
            $departure = \Carbon\Carbon::parse($request->departure_time);
            $arrival = \Carbon\Carbon::parse($request->arrival_time);
            if ($arrival->lt($departure)) {
                $arrival->addDay();
            }
            $data['duration_minutes'] = $departure->diffInMinutes($arrival);
            $data['duration_hours'] = round($departure->diffInHours($arrival, true), 2);
        }
        
        // Handle main image
        if ($request->hasFile('image')) {
            // Delete old image
            if ($bus->image && str_starts_with($bus->image, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $bus->image));
            }
            
            $imagePath = $request->file('image')->store('buses/main', 'public');
            $data['image'] = 'storage/' . $imagePath;
        }
        
        // Handle interior images
        if ($request->hasFile('interior_images')) {
            // Delete old images
            if ($bus->interior_images) {
                foreach ($bus->interior_images as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }
            
            $interiorPaths = [];
            foreach ($request->file('interior_images') as $image) {
                $path = $image->store('buses/interior', 'public');
                $interiorPaths[] = $path;
            }
            $data['interior_images'] = $interiorPaths;
        }
        
        // Handle exterior images
        if ($request->hasFile('exterior_images')) {
            if ($bus->exterior_images) {
                foreach ($bus->exterior_images as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }
            
            $exteriorPaths = [];
            foreach ($request->file('exterior_images') as $image) {
                $path = $image->store('buses/exterior', 'public');
                $exteriorPaths[] = $path;
            }
            $data['exterior_images'] = $exteriorPaths;
        }
        
        $bus->update($data);

        return redirect()->route('agent.listings')->with('success', 'Bus route updated successfully!');
    }

    /**
     * Delete a bus
     */
    public function destroy($id)
    {
        $agent = $this->getCurrentAgent();
        $bus = Bus::where('id', $id)->where('agent_id', $agent->id)->firstOrFail();
        
        // Delete associated images
        if ($bus->image && str_starts_with($bus->image, 'storage/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $bus->image));
        }
        
        if ($bus->interior_images) {
            foreach ($bus->interior_images as $image) {
                Storage::disk('public')->delete($image);
            }
        }
        
        if ($bus->exterior_images) {
            foreach ($bus->exterior_images as $image) {
                Storage::disk('public')->delete($image);
            }
        }
        
        $bus->delete();

        return redirect()->route('agent.listings')->with('success', 'Bus route deleted successfully!');
    }
}
