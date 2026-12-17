<?php

namespace Tests\Unit\Services;

use App\Services\HtmlSanitizer;
use PHPUnit\Framework\TestCase;

class HtmlSanitizerTest extends TestCase
{
    public function test_strips_script_tags_and_event_handlers(): void
    {
        $dirty = '<p onclick="alert(1)">Hello <strong>World</strong></p><script>alert("xss")</script><img src="x" onerror="alert(2)">';

        $clean = HtmlSanitizer::clean($dirty);

        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('onerror', $clean);
        $this->assertStringContainsString('<p>Hello <strong>World</strong></p>', $clean);
    }

    public function test_strips_javascript_urls_and_enforces_rel_on_blank_links(): void
    {
        $dirty = '<a href="javascript:alert(1)">Bad</a><a href="https://example.com" target="_blank">Good</a>';

        $clean = HtmlSanitizer::clean($dirty);

        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringContainsString('href="https://example.com"', $clean);
        $this->assertStringContainsString('rel="noopener noreferrer"', $clean);
    }
}
