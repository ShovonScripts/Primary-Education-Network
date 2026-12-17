<?php

namespace Tests\Feature\Member;

use App\Models\Event;
use App\Models\Opinion;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    public function test_authenticated_member_can_access_dashboard(): void
    {
        $member = $this->loginAsMember();

        $response = $this->get(route('member.dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('member.dashboard');
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('member.dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_dashboard_shows_user_stats(): void
    {
        $member = $this->loginAsMember();

        Opinion::factory()->count(3)->create(['user_id' => $member->id]);
        Event::factory()->published()->count(2)->create();

        $response = $this->get(route('member.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('stats');
        $response->assertViewHas('completion');
    }

    public function test_dashboard_shows_recent_activities(): void
    {
        $member = $this->loginAsMember();

        $response = $this->get(route('member.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('recentActivities');
    }

    public function test_dashboard_shows_achievements(): void
    {
        $member = $this->loginAsMember();

        $response = $this->get(route('member.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('achievements');
    }

    public function test_dashboard_shows_draft_pending_published_opinions(): void
    {
        $member = $this->loginAsMember();

        Opinion::factory()->draft()->create(['user_id' => $member->id]);
        Opinion::factory()->pending()->create(['user_id' => $member->id]);
        Opinion::factory()->published()->create(['user_id' => $member->id]);

        $response = $this->get(route('member.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('draftOpinions');
        $response->assertViewHas('pendingOpinions');
        $response->assertViewHas('publishedOpinions');
    }

    public function test_dashboard_shows_upcoming_events(): void
    {
        $member = $this->loginAsMember();
        Event::factory()->published()->count(3)->create();

        $response = $this->get(route('member.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('upcomingEvents');
    }

    public function test_dashboard_shows_user_registrations(): void
    {
        $member = $this->loginAsMember();

        $response = $this->get(route('member.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('myRegistrations');
    }

    public function test_dashboard_shows_profile_completion_warning_when_incomplete(): void
    {
        $member = $this->loginAsMember([
            'name' => 'Test User',
            'mobile' => '1234567890',
            'dob' => null,
        ]);

        $response = $this->get(route('member.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('needsProfileAttention');
        $response->assertViewHas('completionMessage');
    }

    public function test_dashboard_shows_complete_message_when_profile_full(): void
    {
        $member = $this->loginAsMember([
            'name' => 'Complete User',
            'mobile' => '1234567890',
            'dob' => '1990-01-01',
            'gender' => 'male',
            'school' => 'Test School',
            'designation' => 'teacher',
            'division_id' => 1,
            'district_id' => 1,
            'upazila_id' => 1,
        ]);

        $response = $this->get(route('member.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('completionMessage');
    }
}
