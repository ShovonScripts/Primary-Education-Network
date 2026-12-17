<?php

namespace Tests\Unit\Models;

use App\Models\District;
use App\Models\Division;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Tests\TestCase;

class DivisionTest extends TestCase
{
    public function test_can_be_instantiated_via_factory(): void
    {
        $division = Division::factory()->create();
        $this->assertInstanceOf(Division::class, $division);
    }

    public function test_districts_relationship_returns_has_many(): void
    {
        $division = Division::factory()->create();
        $this->assertInstanceOf(HasMany::class, $division->districts());
    }

    public function test_districts_relationship_returns_district_collection(): void
    {
        $division = Division::factory()->create();
        $district = District::factory()->create(['division_id' => $division->id]);
        $this->assertCount(1, $division->districts);
        $this->assertInstanceOf(District::class, $division->districts->first());
    }

    public function test_users_relationship_returns_users_collection(): void
    {
        $division = Division::factory()->create();
        $user = $this->createMember(['division_id' => $division->id]);
        $this->assertCount(1, $division->users);
        $this->assertInstanceOf(User::class, $division->users->first());
    }
}
