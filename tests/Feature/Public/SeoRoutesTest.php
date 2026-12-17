<?php

namespace Tests\Feature\Public;

use Tests\TestCase;

class SeoRoutesTest extends TestCase
{
    public function test_robots_txt_returns_text(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function test_robots_txt_disallows_in_non_production(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertStatus(200);
        $response->assertSee('Disallow: /');
    }

    public function test_sitemap_xml_returns_xml(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml');
        $response->assertSee('<urlset', false);
    }
}
