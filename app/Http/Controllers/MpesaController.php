<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\MpesaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class MpesaController extends Controller
{
    protected $mpesaService;

    public function __construct(MpesaService $mpesaService)
    {
        $this->mpesaService = $mpesaService;
    }

    /**
     * Initiate STK Push
     */
    public function stkPush(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'amount' => 'required|numeric|min:1',
            'booking_reference' => 'required|string',
            'account_reference' => 'required|string',
        ]);

        $result = $this->mpesaService->stkPush(
            $request->phone,
            $request->amount,
            $request->account_reference,
            'Booking ' . $request->booking_reference
        );

        if ($result['success']) {
            // Store checkout request ID with booking reference for later verification
            Cache::put(
                'mpesa_checkout_' . $result['checkout_request_id'],
                [
                    'booking_reference' => $request->booking_reference,
                    'amount' => $request->amount,
                    'phone' => $request->phone,
                    'status' => 'pending',
                ],
                now()->addMinutes(10)
            );
        }

        return response()->json($result);
    }

    /**
     * Query STK Push status
     */
    public function query(Request $request)
    {
        $request->validate([
            'checkout_request_id' => 'required|string',
        ]);

        $checkoutRequestId = $request->checkout_request_id;
        
        // Check cache first for callback result
        $cachedResult = Cache::get('mpesa_checkout_' . $checkoutRequestId);
        
        if ($cachedResult && isset($cachedResult['status']) && $cachedResult['status'] === 'completed') {
            return response()->json([
                'success' => true,
                'status' => 'completed',
                'transaction_id' => $cachedResult['transaction_id'] ?? null,
                'message' => 'Payment confirmed',
            ]);
        }

        // Query M-Pesa for status
        $result = $this->mpesaService->stkQuery($checkoutRequestId);

        // If completed, update cache and booking
        if ($result['success'] && $result['status'] === 'completed') {
            if ($cachedResult) {
                $cachedResult['status'] = 'completed';
                $cachedResult['transaction_id'] = $result['transaction_id'] ?? null;
                Cache::put('mpesa_checkout_' . $checkoutRequestId, $cachedResult, now()->addMinutes(10));
                
                // Update booking status
                $this->updateBookingStatus($cachedResult['booking_reference'], $result['transaction_id'] ?? null);
            }
        }

        return response()->json($result);
    }

    /**
     * M-Pesa callback endpoint
     */
    public function callback(Request $request)
    {
        Log::info('M-Pesa Callback', ['data' => $request->all()]);

        $result = $this->mpesaService->processCallback($request->all());

        if ($result['success'] && isset($result['checkout_request_id'])) {
            $checkoutRequestId = $result['checkout_request_id'];
            $cachedData = Cache::get('mpesa_checkout_' . $checkoutRequestId);

            if ($cachedData) {
                $cachedData['status'] = 'completed';
                $cachedData['transaction_id'] = $result['transaction_id'];
                Cache::put('mpesa_checkout_' . $checkoutRequestId, $cachedData, now()->addMinutes(10));

                // Update booking
                $this->updateBookingStatus($cachedData['booking_reference'], $result['transaction_id']);
            }
        }

        // M-Pesa expects a specific response format
        return response()->json([
            'ResultCode' => 0,
            'ResultDesc' => 'Accepted',
        ]);
    }

    /**
     * Update booking status after successful payment
     */
    protected function updateBookingStatus($bookingReference, $transactionId = null)
    {
        try {
            $booking = Booking::whereJsonContains('details->booking_reference', $bookingReference)->first();

            if ($booking) {
                $booking->status = 'confirmed';
                
                // Update details with payment info
                $details = $booking->details;
                $details['payment_method'] = 'mpesa';
                $details['mpesa_transaction_id'] = $transactionId;
                $details['paid_at'] = now()->toDateTimeString();
                $booking->details = $details;
                
                $booking->save();

                Log::info('Booking confirmed via M-Pesa', [
                    'booking_reference' => $bookingReference,
                    'transaction_id' => $transactionId,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to update booking status', [
                'booking_reference' => $bookingReference,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
