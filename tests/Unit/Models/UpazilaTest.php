<?php

namespace Tests\Unit\Models;

use App\Models\District;
use App\Models\Upazila;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Tests\TestCase;

class UpazilaTest extends TestCase
{
    public function test_can_be_instantiated_via_factory(): void
    {
        $upazila = Upazila::factory()->create();
        $this->assertInstanceOf(Upazila::class, $upazila);
    }

    public function test_district_relationship_returns_belongs_to(): void
    {
        $upazila = Upazila::factory()->create();
        $this->assertInstanceOf(BelongsTo::class, $upazila->district());
    }

    public function test_district_relationship_returns_parent_district(): void
    {
        $district = District::factory()->create();
        $upazila = Upazila::factory()->create(['district_id' => $district->id]);
        $this->assertInstanceOf(District::class, $upazila->district);
        $this->assertEquals($district->id, $upazila->district->id);
    }

    public function test_users_relationship_returns_users_collection(): void
    {
        $upazila = Upazila::factory()->create();
        $user = $this->createMember(['upazila_id' => $upazila->id]);
        $this->assertCount(1, $upazila->users);
        $this->assertInstanceOf(User::class, $upazila->users->first());
    }
}
