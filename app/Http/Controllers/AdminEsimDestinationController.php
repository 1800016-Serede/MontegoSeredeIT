<?php

namespace App\Http\Controllers;

use App\Models\EsimDestination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminEsimDestinationController extends Controller
{
    /**
     * Display a listing of the eSIM destinations.
     */
    public function index()
    {
        $destinations = EsimDestination::ordered()->get();
        
        return view('admin.esim-destinations.index', compact('destinations'));
    }

    /**
     * Show the form for creating a new eSIM destination.
     */
    public function create()
    {
        return view('admin.esim-destinations.create');
    }

    /**
     * Store a newly created eSIM destination.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'country_code' => 'nullable|string|max:3',
            'flag_url' => 'nullable|url|max:500',
            'price_per_day' => 'required|numeric|min:0',
            'currency' => 'required|string|max:3',
            'coverage_info' => 'nullable|string|max:255',
            'type' => 'required|in:country,region,global',
            'countries_count' => 'nullable|integer|min:0',
            'is_popular' => 'boolean',
            'is_best_value' => 'boolean',
            'display_order' => 'integer',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->all();
        $data['is_popular'] = $request->has('is_popular');
        $data['is_best_value'] = $request->has('is_best_value');
        $data['is_active'] = $request->has('is_active');
        $data['display_order'] = $request->input('display_order', 0);

        EsimDestination::create($data);

        return redirect()->route('admin.esim-destinations.index')
            ->with('success', 'eSIM destination created successfully.');
    }

    /**
     * Show the form for editing the specified eSIM destination.
     */
    public function edit(EsimDestination $esimDestination)
    {
        return view('admin.esim-destinations.edit', compact('esimDestination'));
    }

    /**
     * Update the specified eSIM destination.
     */
    public function update(Request $request, EsimDestination $esimDestination)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'country_code' => 'nullable|string|max:3',
            'flag_url' => 'nullable|url|max:500',
            'price_per_day' => 'required|numeric|min:0',
            'currency' => 'required|string|max:3',
            'coverage_info' => 'nullable|string|max:255',
            'type' => 'required|in:country,region,global',
            'countries_count' => 'nullable|integer|min:0',
            'is_popular' => 'boolean',
            'is_best_value' => 'boolean',
            'display_order' => 'integer',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->all();
        $data['is_popular'] = $request->has('is_popular');
        $data['is_best_value'] = $request->has('is_best_value');
        $data['is_active'] = $request->has('is_active');
        $data['display_order'] = $request->input('display_order', 0);

        $esimDestination->update($data);

        return redirect()->route('admin.esim-destinations.index')
            ->with('success', 'eSIM destination updated successfully.');
    }

    /**
     * Remove the specified eSIM destination.
     */
    public function destroy(EsimDestination $esimDestination)
    {
        $esimDestination->delete();

        return redirect()->route('admin.esim-destinations.index')
            ->with('success', 'eSIM destination deleted successfully.');
    }

    /**
     * Toggle the active status of an eSIM destination.
     */
    public function toggleStatus(EsimDestination $esimDestination)
    {
        $esimDestination->update(['is_active' => !$esimDestination->is_active]);

        return response()->json([
            'success' => true,
            'is_active' => $esimDestination->is_active
        ]);
    }

    /**
     * Quick add preset destinations.
     */
    public function quickAdd(Request $request)
    {
        $preset = $request->input('preset');

        switch ($preset) {
            case 'popular_countries':
                $countries = [
                    ['name' => 'Thailand', 'country_code' => 'TH', 'price_per_day' => 1.52, 'display_order' => 1],
                    ['name' => 'United Arab Emirates', 'country_code' => 'AE', 'price_per_day' => 3.04, 'display_order' => 2],
                    ['name' => 'China', 'country_code' => 'CN', 'price_per_day' => 2.24, 'display_order' => 3],
                    ['name' => 'United States', 'country_code' => 'US', 'price_per_day' => 1.72, 'display_order' => 4],
                    ['name' => 'Mexico', 'country_code' => 'MX', 'price_per_day' => 2.16, 'display_order' => 5],
                    ['name' => 'Japan', 'country_code' => 'JP', 'price_per_day' => 2.20, 'display_order' => 6],
                    ['name' => 'Germany', 'country_code' => 'DE', 'price_per_day' => 1.88, 'display_order' => 7],
                    ['name' => 'Egypt', 'country_code' => 'EG', 'price_per_day' => 2.32, 'display_order' => 8],
                    ['name' => 'Turkey', 'country_code' => 'TR', 'price_per_day' => 1.88, 'display_order' => 9],
                    ['name' => 'United Kingdom', 'country_code' => 'GB', 'price_per_day' => 1.88, 'display_order' => 10],
                ];
                foreach ($countries as $country) {
                    EsimDestination::firstOrCreate(
                        ['country_code' => $country['country_code'], 'type' => 'country'],
                        array_merge($country, ['type' => 'country', 'currency' => 'USD', 'is_active' => true])
                    );
                }
                break;

            case 'regions':
                $regions = [
                    ['name' => 'Europe', 'coverage_info' => '40+ countries', 'countries_count' => 40, 'price_per_day' => 2.50, 'display_order' => 1],
                    ['name' => 'Asia', 'coverage_info' => '30+ countries', 'countries_count' => 30, 'price_per_day' => 2.00, 'display_order' => 2],
                    ['name' => 'Africa', 'coverage_info' => '25+ countries', 'countries_count' => 25, 'price_per_day' => 3.00, 'display_order' => 3],
                    ['name' => 'Americas', 'coverage_info' => '20+ countries', 'countries_count' => 20, 'price_per_day' => 2.50, 'display_order' => 4],
                ];
                foreach ($regions as $region) {
                    EsimDestination::firstOrCreate(
                        ['name' => $region['name'], 'type' => 'region'],
                        array_merge($region, ['type' => 'region', 'currency' => 'USD', 'is_active' => true])
                    );
                }
                break;

            case 'global':
                EsimDestination::firstOrCreate(
                    ['type' => 'global'],
                    [
                        'name' => 'Global',
                        'type' => 'global',
                        'coverage_info' => '200+ countries worldwide',
                        'countries_count' => 200,
                        'price_per_day' => 5.99,
                        'currency' => 'USD',
                        'display_order' => 1,
                        'is_active' => true,
                    ]
                );
                break;
        }

        return redirect()->route('admin.esim-destinations.index')
            ->with('success', 'Preset destinations added successfully.');
    }
}
