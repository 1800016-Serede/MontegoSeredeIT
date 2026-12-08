<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MontegMeal;
use App\Models\MontegoOrder;
use App\Services\FirestoreService;
use Illuminate\Http\Request;

class AdminMontegoFoodsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * Display the Montego Foods admin dashboard
     */
    public function index()
    {
        return view('admin-montego-foods');
    }

    /**
     * Get statistics for the dashboard
     */
    public function getStats()
    {
        $totalMeals = MontegMeal::count();
        $availableMeals = MontegMeal::available()->count();
        $featuredMeals = MontegMeal::featured()->count();
        $todaysOrders = MontegoOrder::today()->count();
        $totalRevenue = MontegoOrder::completed()->sum('total');

        return response()->json([
            'total_meals' => $totalMeals,
            'available_meals' => $availableMeals,
            'featured_meals' => $featuredMeals,
            'todays_orders' => $todaysOrders,
            'total_revenue' => $totalRevenue,
        ]);
    }

    /**
     * JSON list of meals for the admin table (replaces the old Firestore listener).
     */
    public function mealsIndex()
    {
        $meals = MontegMeal::orderBy('name')->get();

        return response()->json([
            'data' => $meals,
            'count' => $meals->count(),
        ]);
    }

    /**
     * Create a new meal.
     */
    public function mealsStore(Request $request)
    {
        $validated = $this->validateMeal($request);

        $meal = MontegMeal::create($validated);

        $firebaseId = FirestoreService::writeMeal(
            $this->toFirestoreSchema($meal),
            null
        );

        if ($firebaseId) {
            $meal->firebase_id = $firebaseId;
            $meal->save();
        }

        return response()->json(['data' => $meal], 201);
    }

    /**
     * Update an existing meal.
     */
    public function mealsUpdate(Request $request, MontegMeal $meal)
    {
        $validated = $this->validateMeal($request);

        $meal->update($validated);

        $firebaseId = FirestoreService::writeMeal(
            $this->toFirestoreSchema($meal),
            $meal->firebase_id
        );

        if ($firebaseId && $firebaseId !== $meal->firebase_id) {
            $meal->firebase_id = $firebaseId;
            $meal->save();
        }

        return response()->json(['data' => $meal]);
    }

    /**
     * Delete a meal.
     */
    public function mealsDestroy(MontegMeal $meal)
    {
        if ($meal->firebase_id) {
            FirestoreService::deleteMeal($meal->firebase_id);
        }

        $meal->delete();

        return response()->json(['message' => 'Meal deleted']);
    }

    /**
     * Map a MontegMeal (snake_case MySQL columns) to the camelCase schema
     * that lib/shared/models/meal.dart and meal_service.dart expect in Firestore.
     */
    private function toFirestoreSchema(MontegMeal $meal): array
    {
        return [
            'name'                 => $meal->name,
            'restaurant'           => $meal->restaurant,
            'imageUrl'             => $meal->image_url,
            'rating'               => $meal->rating ?? 0,
            'deliveryMinutes'      => $meal->delivery_minutes ?? 30,
            'deliveryPrice'        => $meal->delivery_price !== null
                ? ('KSh ' . rtrim(rtrim((string) $meal->delivery_price, '0'), '.'))
                : 'KSh 150',
            'price'                => (float) $meal->price,
            'description'          => $meal->description,
            'category'             => $meal->category,
            'cuisineTag'           => $meal->cuisine_tag,
            'customizationGroups'  => $meal->customization_groups ?? [],
            'toppingOptions'       => $meal->topping_options ?? [],
            'mostLoved'            => (bool) $meal->most_loved,
            'todayOffer'           => (bool) $meal->today_offer,
            'isNew'                => (bool) $meal->is_new,
            'available'            => (bool) $meal->available,
            'featured'             => (bool) $meal->featured,
            'createdAt'            => [
                'timestampValue' => $meal->created_at
                    ? $meal->created_at->toAtomString()
                    : now()->toAtomString(),
            ],
        ];
    }

    private function validateMeal(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'delivery_price' => 'nullable|numeric|min:0',
            'delivery_minutes' => 'nullable|integer|min:0',
            'restaurant' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image_url' => 'nullable|string|max:2048',
            'cuisine_tag' => 'nullable|string|max:100',
            'customization_groups' => 'nullable|array',
            'available' => 'boolean',
            'featured' => 'boolean',
            'most_loved' => 'boolean',
            'today_offer' => 'boolean',
            'is_new' => 'boolean',
        ]);
    }
}
