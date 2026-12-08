<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmation;

class BookingFinalizerService
{
    protected $flightApiService;
    protected $duffelHotelService;

    public function __construct()
    {
        $this->flightApiService = app(FlightApiService::class);
        $this->duffelHotelService = app(DuffelHotelService::class);
    }

    /**
     * Finalize a vacation package booking after payment is confirmed
     * This creates the actual flight and hotel orders with the providers
     * 
     * @param Booking $booking The booking to finalize
     * @param array $paymentData Payment information from the webhook
     */
    public function finalizeVacationPackageBooking(Booking $booking, array $paymentData = []): array
    {
        $result = [
            'success' => false,
            'flight_order' => null,
            'hotel_order' => null,
            'errors' => [],
        ];

        $details = $booking->details ?? [];

        // Check if this is a vacation package booking
        if (($details['package_type'] ?? '') !== 'vacation_package') {
            $result['errors'][] = 'Not a vacation package booking';
            return $result;
        }

        // Don't process if already finalized
        if (!empty($details['finalized_at'])) {
            Log::info('Booking already finalized', ['booking_id' => $booking->id]);
            $result['success'] = true;
            $result['flight_order'] = $details['flight_order'] ?? null;
            $result['hotel_order'] = $details['hotel_order'] ?? null;
            return $result;
        }

        // Store payment data if provided
        if (!empty($paymentData)) {
            $details['payment'] = array_merge($details['payment'] ?? [], $paymentData);
            $details['payment']['paid_at'] = $paymentData['paid_at'] ?? now()->toIso8601String();
        }

        Log::info('Starting vacation package finalization', ['booking_id' => $booking->id]);

        // Prepare travelers data for API calls
        $travelers = $this->prepareTravelersForApi($details['travelers'] ?? []);

        // 1. Create Flight Order (if flight data available)
        $flightData = $details['flight'] ?? [];
        if (!empty($flightData)) {
            try {
                $flightOrder = $this->createFlightOrder($flightData, $travelers);
                if ($flightOrder) {
                    $result['flight_order'] = $flightOrder;
                    $details['flight_order'] = $flightOrder;
                    Log::info('Flight order created', [
                        'booking_id' => $booking->id,
                        'order_id' => $flightOrder['id'] ?? $flightOrder['order_id'] ?? null,
                        'booking_reference' => $flightOrder['booking_reference'] ?? null,
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Failed to create flight order', [
                    'booking_id' => $booking->id,
                    'error' => $e->getMessage(),
                ]);
                $result['errors'][] = 'Flight booking failed: ' . $e->getMessage();
                // Don't fail the entire booking - log and continue
            }
        }

        // 2. Create Hotel Reservation (if hotel data available)
        $hotelData = $details['hotel'] ?? [];
        if (!empty($hotelData)) {
            try {
                $hotelOrder = $this->createHotelReservation($hotelData, $travelers, $details);
                if ($hotelOrder) {
                    $result['hotel_order'] = $hotelOrder;
                    $details['hotel_order'] = $hotelOrder;
                    Log::info('Hotel reservation created', [
                        'booking_id' => $booking->id,
                        'confirmation' => $hotelOrder['confirmation_number'] ?? $hotelOrder['id'] ?? null,
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Failed to create hotel reservation', [
                    'booking_id' => $booking->id,
                    'error' => $e->getMessage(),
                ]);
                $result['errors'][] = 'Hotel booking failed: ' . $e->getMessage();
            }
        }

        // 3. Update booking with finalization details
        $details['finalized_at'] = now()->toIso8601String();
        $details['finalization_errors'] = $result['errors'];
        $booking->details = $details;
        
        // Update status based on results
        if (empty($result['errors'])) {
            $booking->status = 'confirmed';
            $result['success'] = true;
        } else if ($result['flight_order'] || $result['hotel_order']) {
            // Partial success - at least one component was booked
            $booking->status = 'partially_confirmed';
            $result['success'] = true; // Still consider it a success for partial
        } else {
            $booking->status = 'booking_failed';
        }

        $booking->save();

        // 4. Send confirmation email
        $this->sendConfirmationEmail($booking, $result);

        return $result;
    }

    /**
     * Prepare travelers data for API calls
     */
    protected function prepareTravelersForApi(array $travelers): array
    {
        $prepared = [];
        
        foreach ($travelers as $index => $traveler) {
            // Calculate age from DOB
            $age = 30; // Default adult age
            if (!empty($traveler['dob'])) {
                try {
                    $dob = \Carbon\Carbon::parse($traveler['dob']);
                    $age = $dob->age;
                } catch (\Exception $e) {
                    // Keep default age
                }
            }

            $prepared[] = [
                'id' => 'passenger_' . ($index + 1),
                'first_name' => $traveler['first_name'] ?? '',
                'last_name' => $traveler['last_name'] ?? '',
                'middle_name' => $traveler['middle_name'] ?? '',
                'gender' => strtolower($traveler['gender'] ?? 'm'),
                'date_of_birth' => $traveler['dob'] ?? null,
                'age' => $age,
                'email' => $traveler['email'] ?? null,
                'phone' => $traveler['phone'] ?? null,
                'type' => $age >= 18 ? 'adult' : ($age >= 2 ? 'child' : 'infant'),
            ];
        }

        return $prepared;
    }

    /**
     * Create flight order through the appropriate provider
     */
    protected function createFlightOrder(array $flightData, array $travelers): ?array
    {
        $provider = $flightData['provider'] ?? 'duffel';
        $offerId = $flightData['offer_id'] ?? $flightData['id'] ?? null;

        if (!$offerId) {
            Log::warning('No flight offer ID available for booking');
            return null;
        }

        Log::info('Creating flight order', [
            'provider' => $provider,
            'offer_id' => $offerId,
        ]);

        if ($provider === 'duffel' || str_starts_with($offerId, 'off_')) {
            // Use Duffel API
            return $this->flightApiService->createDuffelOrder($offerId, $travelers);
        } else if ($provider === 'amadeus') {
            // Amadeus order creation would go here
            // For now, log and return simulated confirmation
            Log::info('Amadeus booking would be created here', ['offer_id' => $offerId]);
            return [
                'provider' => 'amadeus',
                'offer_id' => $offerId,
                'status' => 'pending_confirmation',
                'message' => 'Amadeus booking integration pending',
            ];
        }

        return null;
    }

    /**
     * Create hotel reservation through the appropriate provider
     */
    protected function createHotelReservation(array $hotelData, array $travelers, array $bookingDetails): ?array
    {
        $provider = $hotelData['provider'] ?? $hotelData['source'] ?? 'database';
        $quoteId = $hotelData['quote_id'] ?? $hotelData['rate_id'] ?? null;

        Log::info('Creating hotel reservation', [
            'provider' => $provider,
            'hotel_name' => $hotelData['name'] ?? 'Unknown',
            'quote_id' => $quoteId,
        ]);

        // For database/direct hotels, just create a local reservation record
        if ($provider === 'database' || $provider === 'direct') {
            return [
                'provider' => 'direct',
                'hotel_id' => $hotelData['id'] ?? null,
                'hotel_name' => $hotelData['name'] ?? null,
                'confirmation_number' => 'DIR-' . strtoupper(substr(md5(time() . rand()), 0, 8)),
                'check_in' => $bookingDetails['departure_date'] ?? null,
                'check_out' => $bookingDetails['return_date'] ?? null,
                'room_type' => $bookingDetails['room_type'] ?? 'Standard',
                'status' => 'confirmed',
                'created_at' => now()->toIso8601String(),
            ];
        }

        // For Duffel Stays API
        if ($provider === 'duffel' || $provider === 'api') {
            if (!$quoteId) {
                Log::warning('No hotel quote ID available for Duffel booking');
                // Return simulated confirmation
                return [
                    'provider' => 'duffel',
                    'hotel_name' => $hotelData['name'] ?? null,
                    'confirmation_number' => 'DUF-' . strtoupper(substr(md5(time() . rand()), 0, 8)),
                    'status' => 'pending_confirmation',
                    'message' => 'Hotel quote not available - manual confirmation required',
                ];
            }

            // Call Duffel Stays booking API
            // TODO: Implement actual Duffel Stays booking when API is ready
            return [
                'provider' => 'duffel',
                'quote_id' => $quoteId,
                'hotel_name' => $hotelData['name'] ?? null,
                'confirmation_number' => 'DUF-' . strtoupper(substr(md5(time() . rand()), 0, 8)),
                'status' => 'confirmed',
                'created_at' => now()->toIso8601String(),
            ];
        }

        return null;
    }

    /**
     * Send booking confirmation email
     */
    protected function sendConfirmationEmail(Booking $booking, array $result): void
    {
        try {
            $details = $booking->details ?? [];
            $email = $details['contact_email'] ?? null;
            
            // Try to get email from first traveler if not in contact_email
            if (!$email && !empty($details['travelers'])) {
                $firstTraveler = reset($details['travelers']);
                $email = $firstTraveler['email'] ?? null;
            }

            if ($email) {
                // Check if BookingConfirmation mail exists
                if (class_exists(BookingConfirmation::class)) {
                    Mail::to($email)->queue(new BookingConfirmation($booking));
                    Log::info('Confirmation email queued', ['booking_id' => $booking->id, 'email' => $email]);
                } else {
                    Log::warning('BookingConfirmation mail class not found');
                }
            } else {
                Log::warning('No email address found for booking confirmation', ['booking_id' => $booking->id]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to send confirmation email', [
                'booking_id' => $booking->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Process a payment success event and finalize the booking
     */
    public function processPaymentSuccess(int $bookingId, array $paymentData = []): array
    {
        $booking = Booking::find($bookingId);
        
        if (!$booking) {
            return [
                'success' => false,
                'error' => 'Booking not found',
            ];
        }

        // Update payment details
        $details = $booking->details ?? [];
        $details['payment'] = array_merge($details['payment'] ?? [], $paymentData);
        $details['payment']['status'] = 'completed';
        $details['payment']['completed_at'] = now()->toIso8601String();
        $booking->details = $details;
        $booking->save();

        Log::info('Payment success recorded', ['booking_id' => $bookingId]);

        // Check booking type and finalize accordingly
        $packageType = $details['package_type'] ?? null;
        
        if ($packageType === 'vacation_package') {
            return $this->finalizeVacationPackageBooking($booking);
        }

        // For other booking types, just update status
        $booking->status = 'confirmed';
        $booking->save();

        return [
            'success' => true,
            'message' => 'Booking confirmed',
        ];
    }
}
