<?php

namespace Tests\Feature\Public;

use Tests\TestCase;

class StaticPageControllerTest extends TestCase
{
    public function test_home_page_loads(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
    }

    public function test_about_page_loads(): void
    {
        $response = $this->get(route('about'));

        $response->assertStatus(200);
    }

    public function test_activities_page_loads(): void
    {
        $response = $this->get(route('activities'));

        $response->assertStatus(200);
    }

    public function test_committee_page_loads(): void
    {
        $response = $this->get(route('committee'));

        $response->assertStatus(200);
    }

    public function test_contact_page_loads(): void
    {
        $response = $this->get(route('contact'));

        $response->assertStatus(200);
    }
}
