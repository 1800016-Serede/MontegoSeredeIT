<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Http\Controllers\FlightController;
use ReflectionMethod;

class FareNamesTest extends TestCase
{
    public function test_preserves_fare_brand_name()
    {
        $controller = app(FlightController::class);
        $method = new ReflectionMethod(get_class($controller), 'prepareFareFamilies');
        $method->setAccessible(true);

        $fareOptions = [
            [
                'id' => 'offer1',
                'slices' => [
                    ['fare_brand_name' => 'Eco Saver', 'conditions' => [], 'segments' => []]
                ],
                'total_amount' => ['amount' => '100.00'],
                'currency' => 'USD',
                'price' => '100.00'
            ]
        ];

        $families = $method->invoke($controller, $fareOptions, []);

        $this->assertNotEmpty($families, 'Expected at least one family returned');
        $this->assertEquals('Eco Saver', $families[0]['provider_name']);
    }
}
