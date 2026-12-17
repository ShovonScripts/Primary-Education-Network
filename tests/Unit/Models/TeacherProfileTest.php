<?php

namespace Tests\Unit\Models;

use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Tests\TestCase;

class TeacherProfileTest extends TestCase
{
    public function test_can_be_instantiated_via_factory(): void
    {
        $profile = TeacherProfile::factory()->create();
        $this->assertInstanceOf(TeacherProfile::class, $profile);
    }

    public function test_social_links_cast_returns_array(): void
    {
        $profile = TeacherProfile::factory()->create([
            'social_links' => ['twitter' => '@test', 'linkedin' => 'https://linked.in/test'],
        ]);
        $this->assertIsArray($profile->social_links);
        $this->assertEquals('@test', $profile->social_links['twitter']);
    }

    public function test_is_public_cast_returns_boolean(): void
    {
        $profile = TeacherProfile::factory()->create(['is_public' => true]);
        $this->assertTrue($profile->is_public);
        $this->assertIsBool($profile->is_public);
    }

    public function test_is_featured_cast_returns_boolean(): void
    {
        $profile = TeacherProfile::factory()->create(['is_featured' => true]);
        $this->assertTrue($profile->is_featured);
        $this->assertIsBool($profile->is_featured);
    }

    public function test_experience_years_cast_returns_integer(): void
    {
        $profile = TeacherProfile::factory()->create(['experience_years' => 10]);
        $this->assertIsInt($profile->experience_years);
        $this->assertEquals(10, $profile->experience_years);
    }

    public function test_user_relationship_returns_belongs_to(): void
    {
        $profile = TeacherProfile::factory()->create();
        $this->assertInstanceOf(BelongsTo::class, $profile->user());
    }

    public function test_user_relationship_returns_owner_user(): void
    {
        $member = $this->createMember();
        $profile = TeacherProfile::factory()->create(['user_id' => $member->id]);
        $this->assertInstanceOf(User::class, $profile->user);
        $this->assertEquals($member->id, $profile->user->id);
    }

    public function test_soft_deletes_excludes_record_from_default_query(): void
    {
        $profile = TeacherProfile::factory()->create();
        $profile->delete();

        $this->assertNotNull($profile->deleted_at);
        $this->assertNull(TeacherProfile::find($profile->id));
    }

    public function test_with_trashed_includes_soft_deleted_record(): void
    {
        $profile = TeacherProfile::factory()->create();
        $profile->delete();

        $found = TeacherProfile::withTrashed()->find($profile->id);
        $this->assertNotNull($found);
    }
}
