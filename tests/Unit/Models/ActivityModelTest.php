<?php

namespace Tests\Unit\Models;

use App\Models\Activity;
use App\Models\Opinion;
use App\Models\User;
use Tests\TestCase;

class ActivityModelTest extends TestCase
{
    public function test_activity_has_required_fillable_fields(): void
    {
        $user = $this->createMember();
        $activity = Activity::create([
            'user_id' => $user->id,
            'type' => 'created',
            'description' => 'Test activity',
            'subject_type' => Opinion::class,
            'subject_id' => 1,
            'properties' => ['key' => 'value'],
        ]);

        $this->assertModelExists($activity);
        $this->assertEquals($user->id, $activity->user_id);
        $this->assertEquals('created', $activity->type->value);
        $this->assertEquals('Test activity', $activity->description);
    }

    public function test_activity_user_relationship(): void
    {
        $user = $this->createMember();
        $activity = Activity::create([
            'user_id' => $user->id,
            'type' => 'created',
            'description' => 'Test activity',
            'subject_type' => Opinion::class,
            'subject_id' => 1,
        ]);

        $this->assertInstanceOf(User::class, $activity->user);
        $this->assertEquals($user->id, $activity->user->id);
    }

    public function test_activity_morphs_to_subject(): void
    {
        $user = $this->createMember();
        $opinion = \App\Models\Opinion::factory()->create(['user_id' => $user->id]);
        $activity = Activity::create([
            'user_id' => $user->id,
            'type' => 'created',
            'description' => 'Test activity',
            'subject_type' => get_class($opinion),
            'subject_id' => $opinion->id,
        ]);

        $this->assertInstanceOf(Opinion::class, $activity->subject);
        $this->assertEquals($opinion->id, $activity->subject->id);
    }
}
