<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Http\Controllers\FlightController;
use ReflectionMethod;

class ConditionsHtmlTest extends TestCase
{
    public function test_change_policy_rendering()
    {
        $controller = app(FlightController::class);
        $method = new ReflectionMethod(get_class($controller), 'renderConditionsHtml');
        $method->setAccessible(true);

        $conditions = [
            'change_before_departure' => [
                'allowed' => true,
                'penalty_amount' => '30.00',
                'penalty_currency' => 'GBP'
            ]
        ];

        $html = $method->invoke($controller, $conditions);

        $this->assertStringContainsString('Before departure: Allowed', $html);
        $this->assertStringContainsString('Penalty: 30.00 GBP', $html);
    }

    public function test_format_provider_notes_allows_small_html_and_sanitizes()
    {
        $controller = app(FlightController::class);
        $method = new ReflectionMethod(get_class($controller), 'formatProviderNotes');
        $method->setAccessible(true);

        $input = "This is <strong>important</strong> and <em>note</em>. Visit www.example.com or https://example.com. <script>alert('x')</script>";
        $html = $method->invoke($controller, $input);

        // allowed tags are present
        $this->assertStringContainsString('<strong>important</strong>', $html);
        $this->assertStringContainsString('<em>note</em>', $html);

        // script is not rendered
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringNotContainsString('alert(', $html);

        // links are autolinked and have safe rel/target
        // href should contain example.com and include safe rel/target attributes
        $this->assertMatchesRegularExpression('/<a[^>]+href=\"[^"]*example\.com[^"]*\"[^>]*rel=\"noopener noreferrer\"/i', $html);
    }
}
