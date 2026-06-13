<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DivisionSeeder::class,
            DistrictSeeder::class,
            UpazilaSeeder::class,
            RolePermissionSeeder::class,
            OpinionCategorySeeder::class,
            ResourceCategorySeeder::class,
            DemoDataSeeder::class,
            SettingsSeeder::class,
            PageSettingSeeder::class,
        ]);
    }
}

