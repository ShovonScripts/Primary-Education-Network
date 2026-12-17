<?php

namespace Tests\Unit\Models;

use App\Models\District;
use App\Models\Division;
use App\Models\Upazila;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Tests\TestCase;

class DistrictTest extends TestCase
{
    public function test_can_be_instantiated_via_factory(): void
    {
        $district = District::factory()->create();
        $this->assertInstanceOf(District::class, $district);
    }

    public function test_division_relationship_returns_belongs_to(): void
    {
        $district = District::factory()->create();
        $this->assertInstanceOf(BelongsTo::class, $district->division());
    }

    public function test_division_relationship_returns_parent_division(): void
    {
        $division = Division::factory()->create();
        $district = District::factory()->create(['division_id' => $division->id]);
        $this->assertInstanceOf(Division::class, $district->division);
        $this->assertEquals($division->id, $district->division->id);
    }

    public function test_upazilas_relationship_returns_has_many(): void
    {
        $district = District::factory()->create();
        $this->assertInstanceOf(HasMany::class, $district->upazilas());
    }

    public function test_upazilas_relationship_returns_upazila_collection(): void
    {
        $district = District::factory()->create();
        $upazila = Upazila::factory()->create(['district_id' => $district->id]);
        $this->assertCount(1, $district->upazilas);
        $this->assertInstanceOf(Upazila::class, $district->upazilas->first());
    }

    public function test_users_relationship_returns_users_collection(): void
    {
        $district = District::factory()->create();
        $user = $this->createMember(['district_id' => $district->id]);
        $this->assertCount(1, $district->users);
        $this->assertInstanceOf(User::class, $district->users->first());
    }
}
