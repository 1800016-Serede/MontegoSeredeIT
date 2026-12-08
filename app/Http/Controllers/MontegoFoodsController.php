<?php

namespace App\Http\Controllers;

use App\Models\MontegMeal;
use Illuminate\Http\Request;

class MontegoFoodsController extends Controller
{
    /**
     * Public menu page — lists available meals grouped by category,
     * with a cart + checkout flow that POSTs to the existing
     * api/montego/orders and api/montego/payments/mpesa endpoints.
     */
    public function index(Request $request)
    {
        $meals = MontegMeal::available()->latest()->get();

        $categories = $meals->pluck('category')
            ->filter()
            ->unique()
            ->values();

        $mealsByCategory = $meals->groupBy('category');

        $featured = $meals->where('featured', true)->values();

        return view('montego-foods', [
            'meals'           => $meals,
            'categories'      => $categories,
            'mealsByCategory' => $mealsByCategory,
            'featured'        => $featured,
        ]);
    }
}
