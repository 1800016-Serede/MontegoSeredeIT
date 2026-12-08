<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    protected $fillable = [
        'name',
        'label',
        'subject',
        'body',
        'description',
        'available_placeholders',
        'is_active',
    ];

    protected $casts = [
        'available_placeholders' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get template by name
     */
    public static function getTemplate(string $name): ?self
    {
        return static::where('name', $name)->where('is_active', true)->first();
    }

    /**
     * Render the template with given data
     */
    public function render(array $data): string
    {
        $body = $this->body;
        
        foreach ($data as $key => $value) {
            if (is_string($value) || is_numeric($value)) {
                $body = str_replace('{{' . $key . '}}', $value, $body);
                $body = str_replace('{{ ' . $key . ' }}', $value, $body);
            }
        }
        
        // Remove any unreplaced placeholders
        $body = preg_replace('/\{\{\s*\w+\s*\}\}/', '', $body);
        
        return $body;
    }

    /**
     * Render subject with given data
     */
    public function renderSubject(array $data): string
    {
        $subject = $this->subject;
        
        foreach ($data as $key => $value) {
            if (is_string($value) || is_numeric($value)) {
                $subject = str_replace('{{' . $key . '}}', $value, $subject);
                $subject = str_replace('{{ ' . $key . ' }}', $value, $subject);
            }
        }
        
        return $subject;
    }

    /**
     * Get default templates for seeding
     */
    public static function getDefaultTemplates(): array
    {
        return [
            [
                'name' => 'booking_confirmation',
                'label' => 'Booking Confirmation',
                'subject' => 'Your Booking Confirmation - #{{booking_id}}',
                'description' => 'Sent to customers after successful booking payment',
                'available_placeholders' => [
                    'customer_name' => 'Customer full name',
                    'booking_id' => 'Booking reference number',
                    'booking_type' => 'Type of booking (flight, tour, etc.)',
                    'booking_details' => 'Formatted booking details',
                    'amount_paid' => 'Total amount paid',
                    'currency' => 'Payment currency',
                    'payment_method' => 'Payment method used',
                    'pnr' => 'PNR/Airline reference (flights only)',
                    'passengers' => 'List of passengers',
                    'app_name' => 'Application name',
                    'support_email' => 'Support email address',
                ],
                'body' => <<<'HTML'
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; }
        .header { background: linear-gradient(135deg, #CF3425 0%, #E78476 100%); color: white; padding: 30px; text-align: center; }
        .content { padding: 30px; background: #f9f9f9; }
        .booking-box { background: white; border-radius: 8px; padding: 20px; margin: 20px 0; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .booking-id { font-size: 24px; font-weight: bold; color: #CF3425; }
        .detail-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
        .detail-label { color: #666; }
        .detail-value { font-weight: bold; }
        .amount { font-size: 28px; color: #28a745; font-weight: bold; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .btn { display: inline-block; background: #CF3425; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Booking Confirmed!</h1>
        <p>Thank you for booking with {{app_name}}</p>
    </div>
    
    <div class="content">
        <p>Dear {{customer_name}},</p>
        
        <p>Great news! Your booking has been confirmed and payment received successfully.</p>
        
        <div class="booking-box">
            <p class="booking-id">Booking #{{booking_id}}</p>
            {{pnr}}
            
            <div class="detail-row">
                <span class="detail-label">Booking Type:</span>
                <span class="detail-value">{{booking_type}}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Payment Method:</span>
                <span class="detail-value">{{payment_method}}</span>
            </div>
            
            {{booking_details}}
            
            {{passengers}}
            
            <div style="text-align: center; margin-top: 20px;">
                <p>Amount Paid</p>
                <p class="amount">{{currency}} {{amount_paid}}</p>
            </div>
        </div>
        
        <p>You can view your booking details anytime by logging into your account.</p>
        
        <p>If you have any questions, please don't hesitate to contact us at {{support_email}}.</p>
        
        <p>Thank you for choosing {{app_name}}!</p>
    </div>
    
    <div class="footer">
        <p>&copy; {{app_name}}. All rights reserved.</p>
        <p>If you didn't make this booking, please contact us immediately.</p>
    </div>
</body>
</html>
HTML,
            ],
            [
                'name' => 'flight_booking_confirmation',
                'label' => 'Flight Booking Confirmation',
                'subject' => 'Flight Booking Confirmed - PNR: {{pnr}} | Booking #{{booking_id}}',
                'description' => 'Sent specifically for flight bookings with PNR details',
                'available_placeholders' => [
                    'customer_name' => 'Customer full name',
                    'booking_id' => 'Booking reference number',
                    'pnr' => 'Airline PNR/Booking Reference',
                    'departure_city' => 'Departure city name',
                    'arrival_city' => 'Arrival city name',
                    'departure_date' => 'Departure date',
                    'departure_time' => 'Departure time',
                    'arrival_time' => 'Arrival time',
                    'airline' => 'Airline name',
                    'flight_number' => 'Flight number',
                    'passengers' => 'List of passengers',
                    'amount_paid' => 'Total amount paid',
                    'currency' => 'Payment currency',
                    'app_name' => 'Application name',
                    'support_email' => 'Support email address',
                ],
                'body' => <<<'HTML'
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; }
        .header { background: linear-gradient(135deg, #CF3425 0%, #E78476 100%); color: white; padding: 30px; text-align: center; }
        .content { padding: 30px; background: #f9f9f9; }
        .pnr-box { background: #fff3cd; border: 2px dashed #ffc107; border-radius: 8px; padding: 20px; text-align: center; margin: 20px 0; }
        .pnr { font-size: 32px; font-weight: bold; color: #856404; letter-spacing: 3px; }
        .flight-card { background: white; border-radius: 8px; padding: 20px; margin: 20px 0; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .flight-route { display: flex; justify-content: space-between; align-items: center; padding: 20px 0; }
        .city { text-align: center; }
        .city-code { font-size: 24px; font-weight: bold; color: #CF3425; }
        .city-name { font-size: 12px; color: #666; }
        .flight-icon { font-size: 24px; }
        .flight-details { border-top: 1px solid #eee; padding-top: 15px; }
        .detail-row { display: flex; justify-content: space-between; padding: 8px 0; }
        .passengers-list { background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 15px 0; }
        .amount { font-size: 28px; color: #28a745; font-weight: bold; text-align: center; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .important { background: #d4edda; border-left: 4px solid #28a745; padding: 15px; margin: 15px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>✈️ Flight Booked!</h1>
        <p>Your flight has been confirmed</p>
    </div>
    
    <div class="content">
        <p>Dear {{customer_name}},</p>
        
        <p>Your flight booking is confirmed! Please save your PNR (Passenger Name Record) - you'll need it at the airport.</p>
        
        <div class="pnr-box">
            <p style="margin: 0; color: #856404;">Your Booking Reference (PNR)</p>
            <p class="pnr">{{pnr}}</p>
            <p style="font-size: 12px; color: #856404; margin: 0;">Keep this safe - you'll need it for check-in</p>
        </div>
        
        <div class="flight-card">
            <div class="flight-route">
                <div class="city">
                    <p class="city-code">{{departure_city}}</p>
                    <p class="city-name">{{departure_time}}</p>
                </div>
                <div class="flight-icon">✈️ →</div>
                <div class="city">
                    <p class="city-code">{{arrival_city}}</p>
                    <p class="city-name">{{arrival_time}}</p>
                </div>
            </div>
            
            <div class="flight-details">
                <div class="detail-row">
                    <span>Date:</span>
                    <strong>{{departure_date}}</strong>
                </div>
                <div class="detail-row">
                    <span>Airline:</span>
                    <strong>{{airline}}</strong>
                </div>
                <div class="detail-row">
                    <span>Flight:</span>
                    <strong>{{flight_number}}</strong>
                </div>
            </div>
        </div>
        
        <div class="passengers-list">
            <strong>Passengers:</strong>
            {{passengers}}
        </div>
        
        <div style="text-align: center; margin: 20px 0;">
            <p>Total Paid</p>
            <p class="amount">{{currency}} {{amount_paid}}</p>
        </div>
        
        <div class="important">
            <strong>Important Reminders:</strong>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li>Arrive at the airport at least 2 hours before domestic flights, 3 hours for international</li>
                <li>Bring a valid ID or passport</li>
                <li>Check baggage allowance with the airline</li>
                <li>Online check-in usually opens 24-48 hours before departure</li>
            </ul>
        </div>
        
        <p>For any questions, contact us at {{support_email}}.</p>
        
        <p>Have a great flight!<br>The {{app_name}} Team</p>
    </div>
    
    <div class="footer">
        <p>&copy; {{app_name}}. All rights reserved.</p>
        <p>Booking Reference: #{{booking_id}}</p>
    </div>
</body>
</html>
HTML,
            ],
            [
                'name' => 'tour_booking_confirmation',
                'label' => 'Tour Booking Confirmation',
                'subject' => 'Tour Booking Confirmed - {{tour_name}} | #{{booking_id}}',
                'description' => 'Sent for tour/experience bookings',
                'available_placeholders' => [
                    'customer_name' => 'Customer full name',
                    'booking_id' => 'Booking reference number',
                    'tour_name' => 'Name of the tour/experience',
                    'tour_date' => 'Tour date',
                    'tour_time' => 'Tour start time',
                    'meeting_point' => 'Meeting point/pickup location',
                    'duration' => 'Tour duration',
                    'guests' => 'Number of guests',
                    'amount_paid' => 'Total amount paid',
                    'currency' => 'Payment currency',
                    'app_name' => 'Application name',
                    'support_email' => 'Support email address',
                ],
                'body' => <<<'HTML'
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; }
        .header { background: linear-gradient(135deg, #CF3425 0%, #E78476 100%); color: white; padding: 30px; text-align: center; }
        .content { padding: 30px; background: #f9f9f9; }
        .tour-card { background: white; border-radius: 8px; padding: 20px; margin: 20px 0; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .tour-name { font-size: 22px; font-weight: bold; color: #CF3425; margin-bottom: 15px; }
        .detail-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
        .detail-icon { width: 30px; }
        .amount { font-size: 28px; color: #28a745; font-weight: bold; text-align: center; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .meeting-point { background: #FBDCD7; border-left: 4px solid #CF3425; padding: 15px; margin: 15px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎫 Tour Booking Confirmed!</h1>
        <p>Get ready for an amazing experience</p>
    </div>
    
    <div class="content">
        <p>Dear {{customer_name}},</p>
        
        <p>Great news! Your tour booking has been confirmed. Here are your booking details:</p>
        
        <div class="tour-card">
            <p class="tour-name">{{tour_name}}</p>
            
            <div class="detail-row">
                <span>📅 Date:</span>
                <strong>{{tour_date}}</strong>
            </div>
            
            <div class="detail-row">
                <span>⏰ Time:</span>
                <strong>{{tour_time}}</strong>
            </div>
            
            <div class="detail-row">
                <span>⏱️ Duration:</span>
                <strong>{{duration}}</strong>
            </div>
            
            <div class="detail-row">
                <span>👥 Guests:</span>
                <strong>{{guests}}</strong>
            </div>
        </div>
        
        <div class="meeting-point">
            <strong>📍 Meeting Point:</strong>
            <p style="margin: 5px 0 0 0;">{{meeting_point}}</p>
        </div>
        
        <div style="text-align: center; margin: 20px 0;">
            <p>Total Paid</p>
            <p class="amount">{{currency}} {{amount_paid}}</p>
        </div>
        
        <p><strong>What to bring:</strong></p>
        <ul>
            <li>This booking confirmation (printed or on phone)</li>
            <li>Valid ID</li>
            <li>Comfortable clothing and shoes</li>
            <li>Camera for photos!</li>
        </ul>
        
        <p>Questions? Contact us at {{support_email}}</p>
        
        <p>Have an amazing experience!<br>The {{app_name}} Team</p>
    </div>
    
    <div class="footer">
        <p>&copy; {{app_name}}. All rights reserved.</p>
        <p>Booking Reference: #{{booking_id}}</p>
    </div>
</body>
</html>
HTML,
            ],
            [
                'name' => 'hotel_booking_confirmation',
                'label' => 'Hotel Booking Confirmation',
                'subject' => 'Hotel Booking Confirmed - {{hotel_name}} | #{{booking_id}}',
                'description' => 'Sent for hotel/accommodation bookings',
                'available_placeholders' => [
                    'customer_name' => 'Customer full name',
                    'booking_id' => 'Booking reference number',
                    'hotel_name' => 'Name of the hotel',
                    'hotel_address' => 'Hotel address',
                    'check_in_date' => 'Check-in date',
                    'check_out_date' => 'Check-out date',
                    'check_in_time' => 'Check-in time',
                    'check_out_time' => 'Check-out time',
                    'room_type' => 'Room type booked',
                    'nights' => 'Number of nights',
                    'guests' => 'Number of guests',
                    'amount_paid' => 'Total amount paid',
                    'currency' => 'Payment currency',
                    'app_name' => 'Application name',
                    'support_email' => 'Support email address',
                ],
                'body' => <<<'HTML'
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; }
        .header { background: linear-gradient(135deg, #CF3425 0%, #E78476 100%); color: white; padding: 30px; text-align: center; }
        .content { padding: 30px; background: #f9f9f9; }
        .hotel-card { background: white; border-radius: 8px; padding: 20px; margin: 20px 0; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .hotel-name { font-size: 22px; font-weight: bold; color: #CF3425; margin-bottom: 5px; }
        .hotel-address { color: #666; font-size: 14px; margin-bottom: 15px; }
        .dates-box { display: flex; justify-content: space-between; background: #FBDCD7; border-radius: 8px; padding: 15px; margin: 15px 0; }
        .date-item { text-align: center; }
        .date-label { font-size: 12px; color: #666; }
        .date-value { font-size: 18px; font-weight: bold; color: #CF3425; }
        .detail-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
        .amount { font-size: 28px; color: #28a745; font-weight: bold; text-align: center; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .info-box { background: #FBDCD7; border-left: 4px solid #CF3425; padding: 15px; margin: 15px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🏨 Hotel Booking Confirmed!</h1>
        <p>Your stay is reserved</p>
    </div>
    
    <div class="content">
        <p>Dear {{customer_name}},</p>
        
        <p>Great news! Your hotel booking has been confirmed. Here are your reservation details:</p>
        
        <div class="hotel-card">
            <p class="hotel-name">{{hotel_name}}</p>
            <p class="hotel-address">📍 {{hotel_address}}</p>
            
            <div class="dates-box">
                <div class="date-item">
                    <p class="date-label">CHECK-IN</p>
                    <p class="date-value">{{check_in_date}}</p>
                    <p class="date-label">{{check_in_time}}</p>
                </div>
                <div class="date-item" style="font-size: 24px; padding-top: 10px;">→</div>
                <div class="date-item">
                    <p class="date-label">CHECK-OUT</p>
                    <p class="date-value">{{check_out_date}}</p>
                    <p class="date-label">{{check_out_time}}</p>
                </div>
            </div>
            
            <div class="detail-row">
                <span>Room Type:</span>
                <strong>{{room_type}}</strong>
            </div>
            
            <div class="detail-row">
                <span>Duration:</span>
                <strong>{{nights}} Night(s)</strong>
            </div>
            
            <div class="detail-row">
                <span>Guests:</span>
                <strong>{{guests}}</strong>
            </div>
        </div>
        
        <div style="text-align: center; margin: 20px 0;">
            <p>Total Paid</p>
            <p class="amount">{{currency}} {{amount_paid}}</p>
        </div>
        
        <div class="info-box">
            <strong>Important Information:</strong>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li>Please present this confirmation email or booking ID at check-in</li>
                <li>Bring a valid ID matching the booking name</li>
                <li>Early check-in/late check-out subject to availability</li>
            </ul>
        </div>
        
        <p>Questions? Contact us at {{support_email}}</p>
        
        <p>Enjoy your stay!<br>The {{app_name}} Team</p>
    </div>
    
    <div class="footer">
        <p>&copy; {{app_name}}. All rights reserved.</p>
        <p>Booking Reference: #{{booking_id}}</p>
    </div>
</body>
</html>
HTML,
            ],
            [
                'name' => 'bus_booking_confirmation',
                'label' => 'Bus Booking Confirmation',
                'subject' => 'Bus Ticket Confirmed - {{route}} | #{{booking_id}}',
                'description' => 'Sent for bus ticket bookings',
                'available_placeholders' => [
                    'customer_name' => 'Customer full name',
                    'booking_id' => 'Booking reference number',
                    'route' => 'Route (e.g., Nairobi to Mombasa)',
                    'departure_city' => 'Departure city',
                    'arrival_city' => 'Arrival city',
                    'departure_date' => 'Departure date',
                    'departure_time' => 'Departure time',
                    'arrival_time' => 'Expected arrival time',
                    'bus_company' => 'Bus company name',
                    'bus_type' => 'Bus type (e.g., Executive, Standard)',
                    'seat_numbers' => 'Assigned seat numbers',
                    'passengers' => 'Number of passengers',
                    'boarding_point' => 'Boarding point/station',
                    'amount_paid' => 'Total amount paid',
                    'currency' => 'Payment currency',
                    'app_name' => 'Application name',
                    'support_email' => 'Support email address',
                ],
                'body' => <<<'HTML'
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; }
        .header { background: linear-gradient(135deg, #CF3425 0%, #E78476 100%); color: white; padding: 30px; text-align: center; }
        .content { padding: 30px; background: #f9f9f9; }
        .ticket-card { background: white; border-radius: 8px; padding: 20px; margin: 20px 0; box-shadow: 0 2px 4px rgba(0,0,0,0.1); border-left: 5px solid #CF3425; }
        .route-box { display: flex; justify-content: space-between; align-items: center; padding: 20px 0; border-bottom: 2px dashed #eee; }
        .city { text-align: center; }
        .city-name { font-size: 20px; font-weight: bold; color: #CF3425; }
        .city-time { font-size: 14px; color: #666; }
        .bus-icon { font-size: 30px; }
        .seat-box { background: #FBDCD7; border-radius: 8px; padding: 15px; text-align: center; margin: 15px 0; }
        .seat-label { font-size: 12px; color: #666; }
        .seat-number { font-size: 24px; font-weight: bold; color: #CF3425; }
        .detail-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
        .amount { font-size: 28px; color: #28a745; font-weight: bold; text-align: center; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .boarding-info { background: #FBDCD7; border-left: 4px solid #CF3425; padding: 15px; margin: 15px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🚌 Bus Ticket Confirmed!</h1>
        <p>Your seat is reserved</p>
    </div>
    
    <div class="content">
        <p>Dear {{customer_name}},</p>
        
        <p>Your bus ticket has been confirmed! Here are your travel details:</p>
        
        <div class="ticket-card">
            <div class="route-box">
                <div class="city">
                    <p class="city-name">{{departure_city}}</p>
                    <p class="city-time">{{departure_time}}</p>
                </div>
                <div class="bus-icon">🚌 →</div>
                <div class="city">
                    <p class="city-name">{{arrival_city}}</p>
                    <p class="city-time">{{arrival_time}}</p>
                </div>
            </div>
            
            <div class="seat-box">
                <p class="seat-label">YOUR SEAT(S)</p>
                <p class="seat-number">{{seat_numbers}}</p>
            </div>
            
            <div class="detail-row">
                <span>📅 Date:</span>
                <strong>{{departure_date}}</strong>
            </div>
            
            <div class="detail-row">
                <span>🚌 Bus Company:</span>
                <strong>{{bus_company}}</strong>
            </div>
            
            <div class="detail-row">
                <span>🎫 Bus Type:</span>
                <strong>{{bus_type}}</strong>
            </div>
            
            <div class="detail-row">
                <span>👥 Passengers:</span>
                <strong>{{passengers}}</strong>
            </div>
        </div>
        
        <div class="boarding-info">
            <strong>📍 Boarding Point:</strong>
            <p style="margin: 5px 0 0 0;">{{boarding_point}}</p>
            <p style="font-size: 12px; color: #666; margin-top: 10px;">Please arrive at least 30 minutes before departure</p>
        </div>
        
        <div style="text-align: center; margin: 20px 0;">
            <p>Total Paid</p>
            <p class="amount">{{currency}} {{amount_paid}}</p>
        </div>
        
        <p><strong>What to bring:</strong></p>
        <ul>
            <li>This ticket confirmation (printed or on phone)</li>
            <li>Valid ID matching booking name</li>
        </ul>
        
        <p>Questions? Contact us at {{support_email}}</p>
        
        <p>Have a safe journey!<br>The {{app_name}} Team</p>
    </div>
    
    <div class="footer">
        <p>&copy; {{app_name}}. All rights reserved.</p>
        <p>Booking Reference: #{{booking_id}}</p>
    </div>
</body>
</html>
HTML,
            ],
            [
                'name' => 'car_rental_confirmation',
                'label' => 'Car Rental Confirmation',
                'subject' => 'Car Rental Confirmed - {{car_name}} | #{{booking_id}}',
                'description' => 'Sent for car rental bookings',
                'available_placeholders' => [
                    'customer_name' => 'Customer full name',
                    'booking_id' => 'Booking reference number',
                    'car_name' => 'Car make and model',
                    'car_type' => 'Car type (SUV, Sedan, etc.)',
                    'pickup_location' => 'Pickup location',
                    'dropoff_location' => 'Drop-off location',
                    'pickup_date' => 'Pickup date',
                    'pickup_time' => 'Pickup time',
                    'dropoff_date' => 'Drop-off date',
                    'dropoff_time' => 'Drop-off time',
                    'rental_days' => 'Number of rental days',
                    'features' => 'Car features (AC, GPS, etc.)',
                    'amount_paid' => 'Total amount paid',
                    'currency' => 'Payment currency',
                    'app_name' => 'Application name',
                    'support_email' => 'Support email address',
                ],
                'body' => <<<'HTML'
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; }
        .header { background: linear-gradient(135deg, #CF3425 0%, #E78476 100%); color: white; padding: 30px; text-align: center; }
        .content { padding: 30px; background: #f9f9f9; }
        .car-card { background: white; border-radius: 8px; padding: 20px; margin: 20px 0; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .car-name { font-size: 22px; font-weight: bold; color: #CF3425; margin-bottom: 5px; }
        .car-type { color: #666; font-size: 14px; background: #f0f0f0; display: inline-block; padding: 3px 10px; border-radius: 15px; }
        .rental-dates { display: flex; justify-content: space-between; background: #FBDCD7; border-radius: 8px; padding: 15px; margin: 15px 0; }
        .date-block { text-align: center; flex: 1; }
        .date-label { font-size: 12px; color: #666; font-weight: bold; }
        .date-value { font-size: 16px; font-weight: bold; color: #CF3425; }
        .date-time { font-size: 12px; color: #666; }
        .detail-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
        .features-box { background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 15px 0; }
        .amount { font-size: 28px; color: #28a745; font-weight: bold; text-align: center; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .location-box { background: #FBDCD7; border-left: 4px solid #CF3425; padding: 15px; margin: 15px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🚗 Car Rental Confirmed!</h1>
        <p>Your vehicle is reserved</p>
    </div>
    
    <div class="content">
        <p>Dear {{customer_name}},</p>
        
        <p>Your car rental has been confirmed! Here are your reservation details:</p>
        
        <div class="car-card">
            <p class="car-name">{{car_name}}</p>
            <span class="car-type">{{car_type}}</span>
            
            <div class="rental-dates">
                <div class="date-block">
                    <p class="date-label">PICKUP</p>
                    <p class="date-value">{{pickup_date}}</p>
                    <p class="date-time">{{pickup_time}}</p>
                </div>
                <div style="display: flex; align-items: center; font-size: 20px;">→</div>
                <div class="date-block">
                    <p class="date-label">RETURN</p>
                    <p class="date-value">{{dropoff_date}}</p>
                    <p class="date-time">{{dropoff_time}}</p>
                </div>
            </div>
            
            <div class="detail-row">
                <span>Rental Duration:</span>
                <strong>{{rental_days}} Day(s)</strong>
            </div>
        </div>
        
        <div class="location-box">
            <strong>📍 Pickup Location:</strong>
            <p style="margin: 5px 0;">{{pickup_location}}</p>
            <strong>📍 Drop-off Location:</strong>
            <p style="margin: 5px 0 0 0;">{{dropoff_location}}</p>
        </div>
        
        <div class="features-box">
            <strong>Car Features:</strong>
            <p style="margin: 5px 0 0 0;">{{features}}</p>
        </div>
        
        <div style="text-align: center; margin: 20px 0;">
            <p>Total Paid</p>
            <p class="amount">{{currency}} {{amount_paid}}</p>
        </div>
        
        <p><strong>What to bring for pickup:</strong></p>
        <ul>
            <li>This confirmation (printed or on phone)</li>
            <li>Valid driver's license</li>
            <li>Credit card in driver's name</li>
            <li>Valid ID/Passport</li>
        </ul>
        
        <p>Questions? Contact us at {{support_email}}</p>
        
        <p>Enjoy your drive!<br>The {{app_name}} Team</p>
    </div>
    
    <div class="footer">
        <p>&copy; {{app_name}}. All rights reserved.</p>
        <p>Booking Reference: #{{booking_id}}</p>
    </div>
</body>
</html>
HTML,
            ],
            [
                'name' => 'password_reset',
                'label' => 'Password Reset',
                'subject' => 'Reset Your Password - {{app_name}}',
                'description' => 'Sent when user requests password reset',
                'available_placeholders' => [
                    'user_name' => 'User name',
                    'reset_link' => 'Password reset URL',
                    'expiry_time' => 'Link expiry time (e.g., 60 minutes)',
                    'app_name' => 'Application name',
                    'support_email' => 'Support email address',
                ],
                'body' => <<<'HTML'
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; }
        .header { background: #CF3425; color: white; padding: 30px; text-align: center; }
        .content { padding: 30px; background: #f9f9f9; }
        .btn { display: inline-block; background: #CF3425; color: white; padding: 15px 40px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
        .warning { background: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin: 15px 0; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🔐 Password Reset</h1>
    </div>
    
    <div class="content">
        <p>Hi {{user_name}},</p>
        
        <p>We received a request to reset your password. Click the button below to create a new password:</p>
        
        <div style="text-align: center;">
            <a href="{{reset_link}}" class="btn">Reset Password</a>
        </div>
        
        <p>This link will expire in {{expiry_time}}.</p>
        
        <div class="warning">
            <strong>Didn't request this?</strong>
            <p style="margin: 5px 0 0 0;">If you didn't request a password reset, you can safely ignore this email. Your password won't be changed.</p>
        </div>
        
        <p>If you're having trouble clicking the button, copy and paste this URL into your browser:</p>
        <p style="word-break: break-all; color: #666; font-size: 12px;">{{reset_link}}</p>
        
        <p>Need help? Contact us at {{support_email}}</p>
    </div>
    
    <div class="footer">
        <p>&copy; {{app_name}}. All rights reserved.</p>
    </div>
</body>
</html>
HTML,
            ],
            [
                'name' => 'welcome',
                'label' => 'Welcome Email',
                'subject' => 'Welcome to {{app_name}}! 🎉',
                'description' => 'Sent to new users after registration',
                'available_placeholders' => [
                    'user_name' => 'User name',
                    'email' => 'User email',
                    'login_url' => 'Login page URL',
                    'app_name' => 'Application name',
                    'support_email' => 'Support email address',
                ],
                'body' => <<<'HTML'
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; }
        .header { background: linear-gradient(135deg, #CF3425 0%, #E78476 100%); color: white; padding: 40px; text-align: center; }
        .content { padding: 30px; background: #f9f9f9; }
        .feature-box { display: flex; align-items: flex-start; margin: 15px 0; padding: 15px; background: white; border-radius: 8px; }
        .feature-icon { font-size: 24px; margin-right: 15px; }
        .btn { display: inline-block; background: #CF3425; color: white; padding: 15px 40px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Welcome to {{app_name}}! 🎉</h1>
        <p>Your journey starts here</p>
    </div>
    
    <div class="content">
        <p>Hi {{user_name}},</p>
        
        <p>Thank you for joining {{app_name}}! We're thrilled to have you on board.</p>
        
        <p><strong>Here's what you can do:</strong></p>
        
        <div class="feature-box">
            <span class="feature-icon">✈️</span>
            <div>
                <strong>Book Flights</strong>
                <p style="margin: 5px 0 0 0; color: #666;">Search and compare the best flight deals worldwide</p>
            </div>
        </div>
        
        <div class="feature-box">
            <span class="feature-icon">🏨</span>
            <div>
                <strong>Find Hotels</strong>
                <p style="margin: 5px 0 0 0; color: #666;">Discover perfect accommodations for your stay</p>
            </div>
        </div>
        
        <div class="feature-box">
            <span class="feature-icon">🎫</span>
            <div>
                <strong>Book Tours</strong>
                <p style="margin: 5px 0 0 0; color: #666;">Explore amazing experiences and activities</p>
            </div>
        </div>
        
        <div style="text-align: center;">
            <a href="{{login_url}}" class="btn">Start Exploring</a>
        </div>
        
        <p>If you have any questions, our support team is here to help at {{support_email}}.</p>
        
        <p>Happy travels!<br>The {{app_name}} Team</p>
    </div>
    
    <div class="footer">
        <p>&copy; {{app_name}}. All rights reserved.</p>
    </div>
</body>
</html>
HTML,
            ],
        ];
    }
}
