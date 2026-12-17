<?php

namespace Tests\Unit\Models;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Tests\TestCase;

class PermissionTest extends TestCase
{
    public function test_can_be_instantiated_via_factory(): void
    {
        $permission = Permission::factory()->create();
        $this->assertInstanceOf(Permission::class, $permission);
    }

    public function test_fillable_attributes_are_set(): void
    {
        $permission = Permission::factory()->create([
            'name' => 'test.permission',
            'display_name' => 'Test Permission',
            'group' => 'Test',
        ]);
        $this->assertEquals('test.permission', $permission->name);
        $this->assertEquals('Test Permission', $permission->display_name);
        $this->assertEquals('Test', $permission->group);
    }

    public function test_roles_relationship_returns_belongs_to_many(): void
    {
        $permission = Permission::factory()->create();
        $this->assertInstanceOf(BelongsToMany::class, $permission->roles());
    }

    public function test_roles_relationship_returns_attached_roles(): void
    {
        $permission = Permission::factory()->create();
        $role = Role::factory()->create();
        $role->permissions()->attach($permission->id);

        $this->assertCount(1, $permission->roles);
        $this->assertInstanceOf(Role::class, $permission->roles->first());
    }
}
