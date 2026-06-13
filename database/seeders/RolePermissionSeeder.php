<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        $admin = Role::create([
            'name' => 'admin',
            'display_name' => 'অ্যাডমিন',
            'description' => 'System administrator with full access',
        ]);

        $member = Role::create([
            'name' => 'member',
            'display_name' => 'সদস্য',
            'description' => 'Registered teacher member',
        ]);

        // Permission Groups
        $permissions = [
            // User management
            ['name' => 'users.view', 'display_name' => 'দেখুন: ব্যবহারকারী', 'group' => 'users'],
            ['name' => 'users.create', 'display_name' => 'তৈরি করুন: ব্যবহারকারী', 'group' => 'users'],
            ['name' => 'users.edit', 'display_name' => 'সম্পাদনা: ব্যবহারকারী', 'group' => 'users'],
            ['name' => 'users.delete', 'display_name' => 'মুছুন: ব্যবহারকারী', 'group' => 'users'],

            // Opinions
            ['name' => 'opinions.view', 'display_name' => 'দেখুন: মতামত', 'group' => 'opinions'],
            ['name' => 'opinions.create', 'display_name' => 'তৈরি করুন: মতামত', 'group' => 'opinions'],
            ['name' => 'opinions.edit', 'display_name' => 'সম্পাদনা: মতামত', 'group' => 'opinions'],
            ['name' => 'opinions.delete', 'display_name' => 'মুছুন: মতামত', 'group' => 'opinions'],
            ['name' => 'opinions.publish', 'display_name' => 'প্রকাশ করুন: মতামত', 'group' => 'opinions'],
            ['name' => 'opinions.approve', 'display_name' => 'অনুমোদন: মতামত', 'group' => 'opinions'],
            ['name' => 'opinions.reject', 'display_name' => 'প্রত্যাখ্যান: মতামত', 'group' => 'opinions'],

            // Categories
            ['name' => 'categories.manage', 'display_name' => 'ব্যবস্থাপনা: বিভাগ', 'group' => 'categories'],

            // Members
            ['name' => 'members.view', 'display_name' => 'দেখুন: সদস্য', 'group' => 'members'],
            ['name' => 'members.approve', 'display_name' => 'অনুমোদন: সদস্য', 'group' => 'members'],
            ['name' => 'members.suspend', 'display_name' => 'স্থগিত: সদস্য', 'group' => 'members'],

            // Settings
            ['name' => 'settings.view', 'display_name' => 'দেখুন: সেটিংস', 'group' => 'settings'],
            ['name' => 'settings.edit', 'display_name' => 'সম্পাদনা: সেটিংস', 'group' => 'settings'],

            // Contact messages
            ['name' => 'messages.view', 'display_name' => 'দেখুন: বার্তা', 'group' => 'messages'],
            ['name' => 'messages.delete', 'display_name' => 'মুছুন: বার্তা', 'group' => 'messages'],

            // Reports
            ['name' => 'reports.view', 'display_name' => 'দেখুন: রিপোর্ট', 'group' => 'reports'],
            ['name' => 'reports.export', 'display_name' => 'এক্সপোর্ট: রিপোর্ট', 'group' => 'reports'],

            // Settings
            ['name' => 'roles.manage', 'display_name' => 'ব্যবস্থাপনা: ভূমিকা', 'group' => 'roles'],
        ];

        $createdPermissions = [];
        foreach ($permissions as $perm) {
            $createdPermissions[$perm['name']] = Permission::create($perm);
        }

        // Assign all permissions to admin
        $admin->permissions()->attach(array_map(fn ($p) => $p->id, $createdPermissions));

        // Member permissions
        $memberPermissions = [
            'opinions.view', 'opinions.create', 'opinions.edit', 'opinions.delete',
        ];
        $member->permissions()->attach(
            array_map(fn ($name) => $createdPermissions[$name]->id, $memberPermissions)
        );
    }
}
