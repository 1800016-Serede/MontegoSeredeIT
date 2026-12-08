<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MontegMeal;
use Illuminate\Http\Request;

class MontegMealController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth:sanctum', 'admin'])->except(['index', 'show']);
    }

    /**
     * Get all meals (publicly available or by admin)
     */
    public function index(Request $request)
    {
        $query = MontegMeal::query();

        if ($request->has('available')) {
            $query->where('available', $request->boolean('available'));
        }

        if ($request->has('featured')) {
            $query->where('featured', $request->boolean('featured'));
        }

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        $meals = $query->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $meals,
            'count' => $meals->count(),
        ]);
    }

    /**
     * Get a single meal
     */
    public function show($id)
    {
        $meal = MontegMeal::where('id', $id)->orWhere('firebase_id', $id)->first();

        if (!$meal) {
            return response()->json(['success' => false, 'message' => 'Meal not found'], 404);
        }

        return response()->json(['success' => true, 'data' => $meal]);
    }

    /**
     * Create a new meal (Admin only)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'price' => 'required|numeric|min:0',
            'delivery_price' => 'nullable|string',
            'delivery_minutes' => 'nullable|integer|min:0',
            'restaurant' => 'nullable|string',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url',
            'cuisine_tag' => 'nullable|string',
            'customization_groups' => 'nullable|array',
            'customization_groups.*.title' => 'nullable|string|max:255',
            'customization_groups.*.required' => 'sometimes|boolean',
            'customization_groups.*.multiSelect' => 'sometimes|boolean',
            'customization_groups.*.options' => 'nullable|array',
            'customization_groups.*.options.*.label' => 'nullable|string|max:255',
            'customization_groups.*.options.*.priceDelta' => 'nullable|numeric',
            'customization_groups.*.options.*.isDefault' => 'sometimes|boolean',
            'available' => 'boolean',
            'featured' => 'boolean',
            'firebase_id' => 'nullable|unique:montego_meals,firebase_id',
        ]);

        $meal = MontegMeal::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Meal created successfully',
            'data' => $meal,
        ], 201);
    }

    /**
     * Update a meal (Admin only)
     */
    public function update(Request $request, $id)
    {
        $meal = MontegMeal::where('id', $id)->orWhere('firebase_id', $id)->first();

        if (!$meal) {
            return response()->json(['success' => false, 'message' => 'Meal not found'], 404);
        }

        $validated = $request->validate([
            'name' => 'string|max:255',
            'category' => 'string',
            'price' => 'numeric|min:0',
            'delivery_price' => 'nullable|string',
            'delivery_minutes' => 'nullable|integer|min:0',
            'restaurant' => 'nullable|string',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url',
            'cuisine_tag' => 'nullable|string',
            'customization_groups' => 'nullable|array',
            'customization_groups.*.title' => 'nullable|string|max:255',
            'customization_groups.*.required' => 'sometimes|boolean',
            'customization_groups.*.multiSelect' => 'sometimes|boolean',
            'customization_groups.*.options' => 'nullable|array',
            'customization_groups.*.options.*.label' => 'nullable|string|max:255',
            'customization_groups.*.options.*.priceDelta' => 'nullable|numeric',
            'customization_groups.*.options.*.isDefault' => 'sometimes|boolean',
            'available' => 'boolean',
            'featured' => 'boolean',
        ]);

        $meal->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Meal updated successfully',
            'data' => $meal,
        ]);
    }

    /**
     * Delete a meal (Admin only)
     */
    public function destroy($id)
    {
        $meal = MontegMeal::where('id', $id)->orWhere('firebase_id', $id)->first();

        if (!$meal) {
            return response()->json(['success' => false, 'message' => 'Meal not found'], 404);
        }

        $mealName = $meal->name;
        $meal->delete();

        return response()->json([
            'success' => true,
            'message' => "Meal '{$mealName}' deleted successfully",
        ]);
    }

    /**
     * Get meals by category
     */
    public function byCategory($category)
    {
        $meals = MontegMeal::byCategory($category)->available()->get();

        return response()->json([
            'success' => true,
            'category' => $category,
            'data' => $meals,
            'count' => $meals->count(),
        ]);
    }

    /**
     * Get featured meals
     */
    public function featured()
    {
        $meals = MontegMeal::featured()->available()->get();

        return response()->json([
            'success' => true,
            'data' => $meals,
            'count' => $meals->count(),
        ]);
    }
}
