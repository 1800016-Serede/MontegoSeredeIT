<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\FlightController;
use ReflectionMethod;

class DebugDuffelFares extends Command
{
    protected $signature = 'debug:duffel-fares {--live=false} {--origin=JFK} {--destination=LAX} {--date=} {--adults=1}';
    protected $description = 'Run representative Duffel payloads through fare preparation to inspect parsed conditions and provider notes. Use --live to fetch live offers from Duffel.';

    public function handle()
    {
        $live = $this->option('live');

        if ($live) {
            $this->info('Running live Duffel search...');
        } else {
            $this->info('Preparing sample Duffel offers...');
        }

        $sampleOffers = [
            [
                'id' => 'offer_test_1',
                'price' => '250.00',
                'raw_price' => 250.00,
                'currency' => 'USD',
                'provider' => 'duffel',
                'name' => 'Economy Saver',
                'offer_name' => 'Saver Promo',
                'slices' => [
                    [
                        'segments' => [
                            [
                                'operating_carrier' => ['name' => 'TestAir', 'iata_code' => 'TA'],
                                'passengers' => []
                            ]
                        ]
                    ]
                ],
                'conditions' => [
                    'baggage' => ['carry_on' => '1 item', 'checked' => '1 x 23kg', 'weight' => null],
                    'advance_seat_selection' => true,
                    'priority_check_in' => false,
                    'priority_boarding' => 'yes',
                    'change_before_departure' => 'Change allowed with fee',
                    'refund_before_departure' => 'Non-refundable',
                ],
                'rules_text' => "Flights are non-refundable. Changes subject to fee. See carrier terms.",
            ],
            [
                'id' => 'offer_test_2',
                'price' => '120.00',
                'raw_price' => 120.00,
                'currency' => 'USD',
                'provider' => 'duffel',
                'name' => 'Basic Economy',
                'slices' => [
                    [
                        'segments' => [
                            [
                                'operating_carrier' => ['name' => 'ValueAir', 'iata_code' => 'VA'],
                                'passengers' => []
                            ]
                        ]
                    ]
                ],
                // intentionally sparse/null conditions from provider
                'conditions' => [
                    'advance_seat_selection' => null,
                    'priority_check_in' => null,
                    'priority_boarding' => null,
                    'change_before_departure' => null,
                    'refund_before_departure' => null
                ],
            ],
            [
                'id' => 'offer_test_3',
                'price' => '650.00',
                'raw_price' => 650.00,
                'currency' => 'USD',
                'provider' => 'duffel',
                'name' => 'Premium Economy Plus',
                'slices' => [
                    [
                        'segments' => [
                            [
                                'operating_carrier' => ['name' => 'PremiumAir', 'iata_code' => 'PA'],
                                'passengers' => []
                            ]
                        ]
                    ]
                ],
                'conditions' => [
                    'baggage' => ['carry_on' => '1 item', 'checked' => '2 x 23kg'],
                    'advance_seat_selection' => 'included',
                    'priority_boarding' => 'included',
                    'change_before_departure' => 'Free changes',
                    'refund_before_departure' => 'Partially refundable',
                ],
                'fare_rules' => "Premium Flex: changes allowed without fee up to 24hrs before departure. Includes seat selection and priority boarding.",
            ],
        ];

        $controller = app(FlightController::class);
        $method = new ReflectionMethod(get_class($controller), 'prepareFareFamilies');
        $method->setAccessible(true);

        if ($live) {
            $origin = $this->option('origin') ?: 'JFK';
            $destination = $this->option('destination') ?: 'LAX';
            $date = $this->option('date') ?: date('Y-m-d', strtotime('+7 days'));
            $adults = (int) $this->option('adults');

            $this->info("Searching Duffel for {$origin} -> {$destination} on {$date} for {$adults} passengers...");
            $flightApi = app(\App\Services\FlightApiService::class);

            try {
                $results = $flightApi->searchFlights([ 'origin' => $origin, 'destination' => $destination, 'departure_date' => $date, 'passengers' => $adults, 'cabin_class' => 'economy' ]);
                $duffelRaw = $results['duffel'] ?? [];

                // Extract offers robustly (Duffel often nests offers in data.offers)
                $offers = $duffelRaw['data']['offers'] ?? $duffelRaw['data'] ?? $duffelRaw['offers'] ?? $duffelRaw ?? [];

                // If the response has a top-level 'data' wrapper with an 'offers' child, normalize
                if (isset($offers['offers'])) {
                    $offers = $offers['offers'];
                }

                // Ensure it's an array of offers
                if (!is_array($offers)) {
                    $this->error('No offers found or unexpected response structure from Duffel.');
                    $offers = [];
                }

                $this->info('Invoking fare preparation on live offers...');
                $families = $method->invoke($controller, $offers, []);

                $this->info('Prepared fare families from live data:');
                $this->line(json_encode($families, JSON_PRETTY_PRINT));

            } catch (\Exception $e) {
                $this->error('Error performing live Duffel search: ' . $e->getMessage());
                $this->line($e->getTraceAsString());
                return 1;
            }
        } else {
            $families = $method->invoke($controller, $sampleOffers, []);

            $this->info('Prepared fare families:');
            $this->line(json_encode($families, JSON_PRETTY_PRINT));
        }

        $this->info('Also rendering buildRulesHtml for each family for quick human check...');
        foreach ($families as $fam) {
            $this->line('---- ' . ($fam['provider_name'] ?? $fam['name']) . ' ----');
            // reuse server-side parsing and formatting (simulate what the JS does)
            $conditions = $fam['conditions'] ?? [];
            $flightData = $fam['flight_data'] ?? [];

            // basic output
            $this->line('Baggage: ' . (is_array($conditions['baggage'] ?? null) ? json_encode($conditions['baggage']) : ($conditions['baggage'] ?? 'none')));
            $this->line('Advance seat selection: ' . var_export($conditions['advance_seat_selection'] ?? 'n/a', true));
            $changePolicy = $conditions['change_before_departure'] ?? $conditions['change'] ?? null;
            $this->line('Change policy: ' . (is_array($changePolicy) ? json_encode($changePolicy) : ($changePolicy ?? 'N/A')));
            $providerNotes = $flightData['rules_text'] ?? $flightData['fare_rules'] ?? $flightData['conditions_text'] ?? 'N/A';
            $this->line('Provider textual notes: ' . (is_array($providerNotes) ? json_encode($providerNotes) : $providerNotes));
            $this->line('');
        }

        $this->info('Done.');
        return 0;
    }
}
