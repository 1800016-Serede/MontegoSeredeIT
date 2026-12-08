<?php

namespace App\Mail;

use App\Models\Booking;
use App\Models\EmailTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class BookingConfirmation extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public Booking $booking;
    protected ?EmailTemplate $template = null;
    protected array $templateData = [];

    /**
     * Create a new message instance.
     */
    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
        $this->prepareTemplateData();
    }

    /**
     * Prepare data for template placeholders.
     */
    protected function prepareTemplateData(): void
    {
        $booking = $this->booking;
        $details = $booking->details ?? [];
        $bookingType = $booking->booking_type ?? 'booking';
        
        // Determine which template to use based on booking type
        $templateName = match ($bookingType) {
            'flight' => 'flight_booking_confirmation',
            'tour' => 'tour_booking_confirmation',
            'hotel' => 'hotel_booking_confirmation',
            'bus' => 'bus_booking_confirmation',
            'car' => 'car_rental_confirmation',
            default => 'booking_confirmation',
        };
        
        // Load template
        $this->template = EmailTemplate::getTemplate($templateName);
        
        // If specific template not found, try generic
        if (!$this->template && $templateName !== 'booking_confirmation') {
            $this->template = EmailTemplate::getTemplate('booking_confirmation');
        }
        
        // Common data
        $this->templateData = [
            'customer_name' => $booking->name ?? 'Valued Customer',
            'booking_id' => $booking->id,
            'booking_type' => ucfirst($bookingType),
            'amount_paid' => number_format($booking->total_price ?? 0, 2),
            'currency' => $booking->currency ?? 'USD',
            'payment_method' => $this->getPaymentMethodDisplay($details['payment']['provider'] ?? 'N/A'),
            'app_name' => config('app.name', 'Milestour'),
            'support_email' => config('mail.from.address', 'support@milestour.com'),
        ];
        
        // Flight-specific data
        if ($bookingType === 'flight') {
            $flightDetails = $details['flight'] ?? $details;
            $this->templateData['pnr'] = $booking->pnr ?? ($details['airline_order']['booking_reference'] ?? 'Pending');
            $this->templateData['departure_city'] = $flightDetails['departure_city'] ?? ($flightDetails['origin'] ?? 'N/A');
            $this->templateData['arrival_city'] = $flightDetails['arrival_city'] ?? ($flightDetails['destination'] ?? 'N/A');
            $this->templateData['departure_date'] = $flightDetails['departure_date'] ?? 'N/A';
            $this->templateData['departure_time'] = $flightDetails['departure_time'] ?? 'N/A';
            $this->templateData['arrival_time'] = $flightDetails['arrival_time'] ?? 'N/A';
            $this->templateData['airline'] = $flightDetails['airline'] ?? 'N/A';
            $this->templateData['flight_number'] = $flightDetails['flight_number'] ?? 'N/A';
            
            // Format passengers list
            $passengers = $details['passengers'] ?? [];
            $passengerHtml = '';
            foreach ($passengers as $p) {
                $name = ($p['first_name'] ?? '') . ' ' . ($p['last_name'] ?? '');
                $type = $p['type'] ?? 'Adult';
                $passengerHtml .= "<li>{$name} ({$type})</li>";
            }
            $this->templateData['passengers'] = $passengerHtml ? "<ul>{$passengerHtml}</ul>" : 'N/A';
        }
        
        // Tour-specific data
        if ($bookingType === 'tour') {
            $tourDetails = $details['tour'] ?? $details;
            $this->templateData['tour_name'] = $tourDetails['name'] ?? ($booking->tour->title ?? 'Tour Experience');
            $this->templateData['tour_date'] = $tourDetails['date'] ?? ($details['travel_date'] ?? 'N/A');
            $this->templateData['tour_time'] = $tourDetails['time'] ?? 'As per itinerary';
            $this->templateData['meeting_point'] = $tourDetails['meeting_point'] ?? 'Will be confirmed via email';
            $this->templateData['duration'] = $tourDetails['duration'] ?? 'As per itinerary';
            $this->templateData['guests'] = ($details['adults'] ?? 1) . ' Adult(s)' . 
                (isset($details['children']) && $details['children'] > 0 ? ', ' . $details['children'] . ' Child(ren)' : '');
        }
        
        // Hotel-specific data
        if ($bookingType === 'hotel') {
            $hotelDetails = $details['hotel'] ?? $details;
            $this->templateData['hotel_name'] = $hotelDetails['name'] ?? ($booking->hotel->name ?? 'Hotel');
            $this->templateData['hotel_address'] = $hotelDetails['address'] ?? ($booking->hotel->address ?? 'N/A');
            $this->templateData['check_in_date'] = $hotelDetails['check_in_date'] ?? ($details['check_in'] ?? 'N/A');
            $this->templateData['check_out_date'] = $hotelDetails['check_out_date'] ?? ($details['check_out'] ?? 'N/A');
            $this->templateData['check_in_time'] = $hotelDetails['check_in_time'] ?? '2:00 PM';
            $this->templateData['check_out_time'] = $hotelDetails['check_out_time'] ?? '11:00 AM';
            $this->templateData['room_type'] = $hotelDetails['room_type'] ?? ($details['room_type'] ?? 'Standard Room');
            $this->templateData['nights'] = $hotelDetails['nights'] ?? ($details['nights'] ?? 1);
            $this->templateData['guests'] = ($details['adults'] ?? 1) . ' Adult(s)' . 
                (isset($details['children']) && $details['children'] > 0 ? ', ' . $details['children'] . ' Child(ren)' : '');
        }
        
        // Bus-specific data
        if ($bookingType === 'bus') {
            $busDetails = $details['bus'] ?? $details;
            $this->templateData['route'] = ($busDetails['departure_city'] ?? 'N/A') . ' to ' . ($busDetails['arrival_city'] ?? 'N/A');
            $this->templateData['departure_city'] = $busDetails['departure_city'] ?? ($busDetails['origin'] ?? 'N/A');
            $this->templateData['arrival_city'] = $busDetails['arrival_city'] ?? ($busDetails['destination'] ?? 'N/A');
            $this->templateData['departure_date'] = $busDetails['departure_date'] ?? ($details['travel_date'] ?? 'N/A');
            $this->templateData['departure_time'] = $busDetails['departure_time'] ?? 'N/A';
            $this->templateData['arrival_time'] = $busDetails['arrival_time'] ?? 'N/A';
            $this->templateData['bus_company'] = $busDetails['company'] ?? ($booking->bus->company ?? 'N/A');
            $this->templateData['bus_type'] = $busDetails['type'] ?? ($busDetails['bus_type'] ?? 'Standard');
            $this->templateData['seat_numbers'] = $busDetails['seat_numbers'] ?? ($details['seats'] ?? 'Assigned at boarding');
            $this->templateData['passengers'] = $details['passengers'] ?? 1;
            $this->templateData['boarding_point'] = $busDetails['boarding_point'] ?? ($details['pickup_point'] ?? 'Main Bus Station');
        }
        
        // Car rental-specific data
        if ($bookingType === 'car') {
            $carDetails = $details['car'] ?? $details;
            $this->templateData['car_name'] = $carDetails['name'] ?? ($booking->car->name ?? 'Vehicle');
            $this->templateData['car_type'] = $carDetails['type'] ?? ($carDetails['car_type'] ?? 'Standard');
            $this->templateData['pickup_location'] = $carDetails['pickup_location'] ?? ($details['pickup'] ?? 'N/A');
            $this->templateData['dropoff_location'] = $carDetails['dropoff_location'] ?? ($details['dropoff'] ?? 'Same as pickup');
            $this->templateData['pickup_date'] = $carDetails['pickup_date'] ?? ($details['start_date'] ?? 'N/A');
            $this->templateData['pickup_time'] = $carDetails['pickup_time'] ?? '10:00 AM';
            $this->templateData['dropoff_date'] = $carDetails['dropoff_date'] ?? ($details['end_date'] ?? 'N/A');
            $this->templateData['dropoff_time'] = $carDetails['dropoff_time'] ?? '10:00 AM';
            $this->templateData['rental_days'] = $carDetails['days'] ?? ($details['rental_days'] ?? 1);
            $this->templateData['features'] = $carDetails['features'] ?? 'Air Conditioning, Radio';
        }
        
        // Generic booking details for fallback template
        $this->templateData['booking_details'] = $this->formatBookingDetails();
    }

    /**
     * Format booking details for generic template.
     */
    protected function formatBookingDetails(): string
    {
        $details = $this->booking->details ?? [];
        $html = '';
        $bookingType = $this->booking->booking_type;

        if ($bookingType === 'flight') {
            $flight = $details['flight'] ?? $details;
            $html .= '<div class="detail-row"><span>Route:</span><strong>' . 
                ($flight['origin'] ?? 'N/A') . ' → ' . ($flight['destination'] ?? 'N/A') . '</strong></div>';
            $html .= '<div class="detail-row"><span>Date:</span><strong>' . 
                ($flight['departure_date'] ?? 'N/A') . '</strong></div>';
        }
        
        if ($bookingType === 'hotel') {
            $hotel = $details['hotel'] ?? $details;
            $html .= '<div class="detail-row"><span>Hotel:</span><strong>' . 
                ($hotel['name'] ?? 'N/A') . '</strong></div>';
            $html .= '<div class="detail-row"><span>Check-in:</span><strong>' . 
                ($hotel['check_in_date'] ?? $details['check_in'] ?? 'N/A') . '</strong></div>';
            $html .= '<div class="detail-row"><span>Check-out:</span><strong>' . 
                ($hotel['check_out_date'] ?? $details['check_out'] ?? 'N/A') . '</strong></div>';
        }
        
        if ($bookingType === 'bus') {
            $bus = $details['bus'] ?? $details;
            $html .= '<div class="detail-row"><span>Route:</span><strong>' . 
                ($bus['departure_city'] ?? 'N/A') . ' → ' . ($bus['arrival_city'] ?? 'N/A') . '</strong></div>';
            $html .= '<div class="detail-row"><span>Date:</span><strong>' . 
                ($bus['departure_date'] ?? $details['travel_date'] ?? 'N/A') . '</strong></div>';
        }
        
        if ($bookingType === 'car') {
            $car = $details['car'] ?? $details;
            $html .= '<div class="detail-row"><span>Vehicle:</span><strong>' . 
                ($car['name'] ?? 'N/A') . '</strong></div>';
            $html .= '<div class="detail-row"><span>Pickup:</span><strong>' . 
                ($car['pickup_date'] ?? $details['start_date'] ?? 'N/A') . '</strong></div>';
            $html .= '<div class="detail-row"><span>Return:</span><strong>' . 
                ($car['dropoff_date'] ?? $details['end_date'] ?? 'N/A') . '</strong></div>';
        }

        return $html;
    }

    /**
     * Get human-readable payment method.
     */
    protected function getPaymentMethodDisplay(string $provider): string
    {
        return match ($provider) {
            'stripe' => 'Credit/Debit Card (Stripe)',
            'mpesa' => 'M-Pesa',
            'paypal' => 'PayPal',
            'bank_transfer' => 'Bank Transfer',
            default => ucfirst($provider),
        };
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->template 
            ? $this->template->renderSubject($this->templateData)
            : 'Your Booking Confirmation - #' . $this->booking->id;

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        // Use database template if available
        if ($this->template) {
            return new Content(
                htmlString: $this->template->render($this->templateData),
            );
        }

        // Fallback to Blade view
        Log::info('No database email template found, using Blade view for booking: ' . $this->booking->id);
        return new Content(
            view: 'emails.booking-confirmation',
            with: ['booking' => $this->booking],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}