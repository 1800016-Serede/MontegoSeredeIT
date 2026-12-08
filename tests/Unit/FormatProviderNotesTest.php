<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Http\Controllers\FlightController;
use ReflectionMethod;

class FormatProviderNotesTest extends TestCase
{
    public function test_format_provider_notes_autolinks_and_escapes()
    {
        $controller = app(FlightController::class);
        $method = new ReflectionMethod(get_class($controller), 'formatProviderNotes');
        $method->setAccessible(true);

        $input = "Please see https://example.com for details. <script>alert('x');</script> New line.";
        $html = $method->invoke($controller, $input);

        $this->assertStringContainsString('<a href="https://example.com"', $html, 'URL should be autolinked');
        $this->assertStringNotContainsString('<script>', $html, 'Script tags should be removed');
        $this->assertStringNotContainsString('alert(', $html, 'Inline script content should not be present');
    }
}
