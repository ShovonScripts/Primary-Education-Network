<?php

namespace Tests\Unit\Models;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Tests\TestCase;

class RoleTest extends TestCase
{
    public function test_can_be_instantiated_via_factory(): void
    {
        $role = Role::factory()->create();
        $this->assertInstanceOf(Role::class, $role);
    }

    public function test_fillable_attributes_are_set(): void
    {
        $role = Role::factory()->create([
            'name' => 'custom_role',
            'display_name' => 'Custom Role',
            'description' => 'A custom role description',
        ]);
        $this->assertEquals('custom_role', $role->name);
        $this->assertEquals('Custom Role', $role->display_name);
        $this->assertEquals('A custom role description', $role->description);
    }

    public function test_permissions_relationship_returns_belongs_to_many(): void
    {
        $role = Role::factory()->create();
        $this->assertInstanceOf(BelongsToMany::class, $role->permissions());
    }

    public function test_permissions_relationship_returns_attached_permissions(): void
    {
        $role = Role::factory()->create();
        $permission = Permission::factory()->create();
        $role->permissions()->attach($permission->id);

        $this->assertCount(1, $role->permissions);
        $this->assertInstanceOf(Permission::class, $role->permissions->first());
    }
}
