<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use Illuminate\Http\Request;

class DealController extends Controller
{
    /**
     * Display a listing of the deals
     */
    public function index()
    {
        $deals = Deal::where('is_active', true)
            ->orderBy('price', 'asc')
            ->paginate(20);

        return view('deals.index', compact('deals'));
    }

    /**
     * Display the specified deal
     */
    public function show($id)
    {
        $deal = Deal::findOrFail($id);

        // Get similar deals from the same country
        $similarDeals = Deal::where('id', '!=', $id)
            ->where('country', $deal->country)
            ->where('is_active', true)
            ->limit(6)
            ->get();

        return view('deals.show', compact('deal', 'similarDeals'));
    }

    /**
     * Display featured deals for homepage
     */
    public function featured()
    {
        $deals = Deal::where('is_featured', true)
            ->where('is_active', true)
            ->orderBy('price', 'asc')
            ->limit(12)
            ->get();

        return response()->json($deals);
    }

    /**
     * Display deals by country
     */
    public function byCountry($country)
    {
        $deals = Deal::where('country', $country)
            ->where('is_active', true)
            ->orderBy('price', 'asc')
            ->paginate(20);

        return view('deals.country', compact('deals', 'country'));
    }

    /**
     * Display deals by destination
     */
    public function byDestination($destination)
    {
        $deals = Deal::where('destination', 'like', '%' . $destination . '%')
            ->where('is_active', true)
            ->orderBy('price', 'asc')
            ->paginate(20);

        return view('deals.destination', compact('deals', 'destination'));
    }

    /**
     * Search deals
     */
    public function search(Request $request)
    {
        $query = Deal::where('is_active', true);

        if ($request->has('destination') && $request->destination) {
            $query->where('destination', 'like', '%' . $request->destination . '%');
        }

        if ($request->has('country') && $request->country) {
            $query->where('country', $request->country);
        }

        if ($request->has('min_price') && $request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->has('max_price') && $request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->has('from_code') && $request->from_code) {
            $query->where('from_code', $request->from_code);
        }

        if ($request->has('to_code') && $request->to_code) {
            $query->where('to_code', $request->to_code);
        }

        $deals = $query->orderBy('price', 'asc')->paginate(20);

        return view('deals.search', compact('deals'));
    }
}