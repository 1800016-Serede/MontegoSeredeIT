<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MontegoOrder;
use App\Services\MpesaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Services\FirestoreService;

class MontegoMpesaPaymentController extends Controller
{
    public function __construct(protected MpesaService $mpesaService)
    {
    }

    public function create(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'nullable|string|max:255',
            'customer_phone' => 'required|string|max:30',
            'total' => 'required|numeric|min:1',
            'item_count' => 'required|integer|min:1',
            'items' => 'required|array|min:1',
            'notes' => 'nullable|string',
        ]);

        $order = MontegoOrder::create([
            'customer_name' => $validated['customer_name'] ?? 'Guest Customer',
            'customer_phone' => $validated['customer_phone'],
            'item_count' => $validated['item_count'],
            'total' => $validated['total'],
            'status' => 'pending',
            'items' => $validated['items'],
            'notes' => $validated['notes'] ?? null,
            'payment_method' => 'mpesa',
            'payment_status' => 'pending',
        ]);

        $reference = 'MTO-' . str_pad((string) $order->id, 6, '0', STR_PAD_LEFT);

        $result = $this->mpesaService->stkPush(
            $validated['customer_phone'],
            $validated['total'],
            $reference,
            'Montego Foods order #' . $order->id,
            url('/api/montego/payments/mpesa/callback')
        );

        if (!($result['success'] ?? false)) {
            $order->update([
                'status' => 'cancelled',
                'payment_status' => 'failed',
                'payment_meta' => [
                    'error' => $result['message'] ?? 'Unable to initiate M-Pesa payment',
                ],
            ]);

            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'Unable to initiate M-Pesa payment',
                'data' => [
                    'order_id' => $order->id,
                ],
            ], 422);
        }

        $paymentMeta = [
            'checkout_request_id' => $result['checkout_request_id'] ?? null,
            'merchant_request_id' => $result['merchant_request_id'] ?? null,
            'reference' => $reference,
            'initiated_at' => now()->toDateTimeString(),
        ];

        $order->update([
            'mpesa_checkout_request_id' => $result['checkout_request_id'] ?? null,
            'mpesa_merchant_request_id' => $result['merchant_request_id'] ?? null,
            'payment_meta' => $paymentMeta,
        ]);

        // Cache mapping by both checkoutRequestId (if available) and order id so
        // status lookups using either key succeed.
        $cacheData = [
            'order_id' => $order->id,
            'reference' => $reference,
            'amount' => $validated['total'],
            'phone' => $validated['customer_phone'],
            'status' => 'pending',
        ];

        $expiresAt = now()->addMinutes(30);

        // If we have a CheckoutRequestID, cache by that key as well as by order id.
        if (!empty($result['checkout_request_id'])) {
            Cache::put('montego_mpesa_checkout_' . $result['checkout_request_id'], $cacheData, $expiresAt);
        }

        // Always cache by order id as fallback
        Cache::put('montego_mpesa_checkout_' . $order->id, $cacheData, $expiresAt);

        return response()->json([
            'success' => true,
            'message' => $result['response_description'] ?? 'M-Pesa STK Push sent. Check your phone.',
            'data' => [
                'order_id' => $order->id,
                'checkout_request_id' => $result['checkout_request_id'] ?? null,
                'merchant_request_id' => $result['merchant_request_id'] ?? null,
                'status' => 'pending',
            ],
        ]);
    }

    public function callback(Request $request)
    {
        Log::info('Montego M-Pesa callback', ['payload' => $request->all()]);

        $result = $this->mpesaService->processCallback($request->all());

        if ($result['success'] ?? false) {
            $checkoutRequestId = $result['checkout_request_id'] ?? null;
            $cacheKey = 'montego_mpesa_checkout_' . ($checkoutRequestId ?: '');
            $cached = $checkoutRequestId ? Cache::get($cacheKey) : null;

            $order = null;
            if ($cached && isset($cached['order_id'])) {
                $order = MontegoOrder::find($cached['order_id']);
            }

            if ($order) {
                $order->update([
                    'status' => 'completed',
                    'payment_status' => 'paid',
                    'mpesa_receipt_number' => $result['transaction_id'] ?? null,
                    'mpesa_phone_number' => $result['phone'] ?? ($cached['phone'] ?? null),
                    'mpesa_transaction_date' => $result['transaction_date'] ?? null,
                    'paid_at' => now(),
                    'payment_meta' => array_merge($order->payment_meta ?? [], [
                        'callback_result' => $result,
                    ]),
                ]);

                // Attempt to publish order to Firestore so mobile/admin realtime listeners receive it
                try {
                    $fireData = $order->toArray();
                    // Normalize field names to match client expectations
                    $fireData['customerName'] = $order->customer_name;
                    $fireData['customerPhone'] = $order->customer_phone;
                    $fireData['itemCount'] = $order->item_count;
                    $fireData['createdAt'] = $order->created_at?->toDateTimeString();
                    $fireData['status'] = $order->status;
                    // Use existing firebase_id if available, else derive a doc id
                    $docId = $order->firebase_id ?: 'order-' . $order->id;
                    FirestoreService::writeOrder($fireData, $docId);
                } catch (\Exception $e) {
                    Log::error('Failed to write order to Firestore after M-Pesa callback', ['error' => $e->getMessage(), 'order_id' => $order->id]);
                }
            }

            if ($checkoutRequestId) {
                Cache::put($cacheKey, array_merge($cached ?? [], [
                    'status' => 'completed',
                    'transaction_id' => $result['transaction_id'] ?? null,
                ]), now()->addMinutes(30));
            }
        } elseif (($result['checkout_request_id'] ?? null) && ($cached = Cache::get('montego_mpesa_checkout_' . $result['checkout_request_id']))) {
            $order = MontegoOrder::find($cached['order_id'] ?? null);

            if ($order) {
                $order->update([
                    'status' => 'cancelled',
                    'payment_status' => 'failed',
                    'payment_meta' => array_merge($order->payment_meta ?? [], [
                        'callback_result' => $result,
                    ]),
                ]);
            }

            Cache::put('montego_mpesa_checkout_' . $result['checkout_request_id'], array_merge($cached, [
                'status' => 'failed',
            ]), now()->addMinutes(30));
        }

        return response()->json([
            'ResultCode' => 0,
            'ResultDesc' => 'Accepted',
        ]);
    }

    public function status(string $checkoutRequestId)
    {
        $cached = Cache::get('montego_mpesa_checkout_' . $checkoutRequestId);

        // If cache missing for this checkoutRequestId, try to find an order by
        // mpesa_checkout_request_id in the DB as a fallback (handles race/expiry).
        $order = null;
        if ($cached && isset($cached['order_id'])) {
            $order = MontegoOrder::find($cached['order_id']);
        } else {
            $order = MontegoOrder::where('mpesa_checkout_request_id', $checkoutRequestId)->first();
        }

        // If still not found and the checkoutRequestId might actually be an order id,
        // attempt to load by order id as a last resort.
        if (!$order) {
            $possibleOrder = MontegoOrder::find($checkoutRequestId);
            if ($possibleOrder) {
                $order = $possibleOrder;
            }
        }

        $paymentStatus = $order?->payment_status ?? ($cached['status'] ?? 'pending');
        $normalizedStatus = $paymentStatus === 'paid' ? 'completed' : $paymentStatus;

        return response()->json([
            'success' => true,
            'data' => [
                'order_id' => $order?->id,
                'status' => $normalizedStatus,
                'transaction_id' => $order?->mpesa_receipt_number,
                'message' => $normalizedStatus === 'completed'
                    ? 'Payment confirmed.'
                    : 'Awaiting M-Pesa confirmation.',
            ],
        ]);
    }

    /**
     * Re-initiate STK Push for an existing order (resend)
     */
    public function resend(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|integer|exists:montego_orders,id',
        ]);

        $order = MontegoOrder::find($validated['order_id']);
        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        if ($order->payment_status === 'paid' || $order->status === 'completed') {
            return response()->json(['success' => false, 'message' => 'Order already paid'], 400);
        }

        $reference = 'MTO-' . str_pad((string) $order->id, 6, '0', STR_PAD_LEFT);

        $result = $this->mpesaService->stkPush(
            $order->customer_phone,
            $order->total,
            $reference,
            'Montego Foods order #' . $order->id,
            url('/api/montego/payments/mpesa/callback')
        );

        if (!($result['success'] ?? false)) {
            // update order payment meta with error
            $order->update(['payment_meta' => array_merge($order->payment_meta ?? [], ['last_resend_error' => $result['message'] ?? 'Resend failed'])]);

            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'Unable to re-initiate M-Pesa payment',
            ], 422);
        }

        $order->update([
            'mpesa_checkout_request_id' => $result['checkout_request_id'] ?? $order->mpesa_checkout_request_id,
            'mpesa_merchant_request_id' => $result['merchant_request_id'] ?? $order->mpesa_merchant_request_id,
            'payment_meta' => array_merge($order->payment_meta ?? [], ['last_resend_at' => now()->toDateTimeString(), 'last_checkout_request_id' => $result['checkout_request_id'] ?? null]),
            'payment_status' => 'pending',
        ]);

        // Update cache similar to create()
        $cacheData = [
            'order_id' => $order->id,
            'reference' => $reference,
            'amount' => $order->total,
            'phone' => $order->customer_phone,
            'status' => 'pending',
        ];

        if (!empty($result['checkout_request_id'])) {
            Cache::put('montego_mpesa_checkout_' . $result['checkout_request_id'], $cacheData, now()->addMinutes(30));
        }
        Cache::put('montego_mpesa_checkout_' . $order->id, $cacheData, now()->addMinutes(30));

        return response()->json([
            'success' => true,
            'message' => $result['response_description'] ?? 'M-Pesa STK Push resent. Check your phone.',
            'data' => [
                'order_id' => $order->id,
                'checkout_request_id' => $result['checkout_request_id'] ?? null,
            ],
        ]);
    }
}