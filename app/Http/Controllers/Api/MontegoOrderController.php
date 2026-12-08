<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MontegoOrder;
use Illuminate\Http\Request;

class MontegoOrderController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth:sanctum', 'admin'])->except(['store']);
    }

    /**
     * Get all orders with pagination
     */
    public function index(Request $request)
    {
        $query = MontegoOrder::query();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $orders = $query->latest()->paginate($request->get('per_page', 20));

        return response()->json([
            'success' => true,
            'data' => $orders->items(),
            'pagination' => [
                'total' => $orders->total(),
                'per_page' => $orders->perPage(),
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
            ],
        ]);
    }

    /**
     * Get a single order
     */
    public function show($id)
    {
        $order = MontegoOrder::where('id', $id)->orWhere('firebase_id', $id)->first();

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        return response()->json(['success' => true, 'data' => $order]);
    }

    /**
     * Create a new order (Mobile app & customers)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'nullable|email',
            'customer_phone' => 'nullable|string',
            'item_count' => 'required|integer|min:1',
            'total' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'notes' => 'nullable|string',
            'firebase_id' => 'nullable|unique:montego_orders,firebase_id',
        ]);

        $order = MontegoOrder::create($validated);

        // Attempt to write the freshly created order to Firestore so mobile clients
        // listening to the 'orders' collection see it immediately. Use a deterministic
        // document id derived from the order id to avoid duplicates.
        try {
            $docId = 'order-' . $order->id;
            $fireData = $order->toArray();
            // Normalize to client-friendly fields
            $fireData['customerName'] = $order->customer_name;
            $fireData['customerPhone'] = $order->customer_phone;
            $fireData['itemCount'] = $order->item_count;
            $fireData['createdAt'] = $order->created_at?->toDateTimeString();

            $ok = \App\Services\FirestoreService::writeOrder($fireData, $docId);
            if ($ok) {
                $order->firebase_id = $docId;
                $order->save();
            }
        } catch (\Exception $e) {
            // Log but do not fail the API — order is persisted in MySQL regardless.
            logger()->error('Failed to publish order to Firestore on create', ['error' => $e->getMessage(), 'order_id' => $order->id]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Order created successfully',
            'data' => $order,
        ], 201);
    }

    /**
     * Update order status (Admin only)
     */
    public function update(Request $request, $id)
    {
        $order = MontegoOrder::where('id', $id)->orWhere('firebase_id', $id)->first();

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        $order->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Order updated successfully',
            'data' => $order,
        ]);
    }

    /**
     * Get today's orders
     */
    public function today()
    {
        $orders = MontegoOrder::today()->latest()->get();

        return response()->json([
            'success' => true,
            'date' => today()->toDateString(),
            'data' => $orders,
            'count' => $orders->count(),
            'total_revenue' => $orders->sum('total'),
        ]);
    }

    /**
     * Get orders statistics
     */
    public function statistics(Request $request)
    {
        $startDate = $request->get('start_date', today()->subDays(30));
        $endDate = $request->get('end_date', today());

        $query = MontegoOrder::whereBetween('created_at', [$startDate, $endDate]);

        return response()->json([
            'success' => true,
            'total_orders' => $query->count(),
            'completed_orders' => $query->clone()->where('status', 'completed')->count(),
            'pending_orders' => $query->clone()->where('status', 'pending')->count(),
            'total_revenue' => $query->clone()->sum('total'),
            'average_order_value' => $query->clone()->avg('total'),
            'date_range' => [
                'start' => $startDate,
                'end' => $endDate,
            ],
        ]);
    }

    /**
     * Get top performing meals
     */
    public function topMeals()
    {
        $orders = MontegoOrder::completed()->get();
        $mealStats = [];

        foreach ($orders as $order) {
            $items = $order->items ?? [];
            foreach ($items as $item) {
                $mealId = $item['id'] ?? null;
                if ($mealId) {
                    if (!isset($mealStats[$mealId])) {
                        $mealStats[$mealId] = [
                            'name' => $item['name'] ?? 'Unknown',
                            'quantity' => 0,
                            'revenue' => 0,
                        ];
                    }
                    $mealStats[$mealId]['quantity'] += $item['quantity'] ?? 1;
                    $mealStats[$mealId]['revenue'] += $item['price'] ?? 0 * ($item['quantity'] ?? 1);
                }
            }
        }

        usort($mealStats, fn($a, $b) => $b['quantity'] <=> $a['quantity']);

        return response()->json([
            'success' => true,
            'data' => array_slice($mealStats, 0, 10),
        ]);
    }
}
