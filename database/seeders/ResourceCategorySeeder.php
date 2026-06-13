<?php

namespace Database\Seeders;

use App\Models\ResourceCategory;
use Illuminate\Database\Seeder;

class ResourceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'শিক্ষা কারিকুলাম', 'slug' => 'shikkha-curriculum', 'description' => 'পাঠ্যসূচি ও শিক্ষাক্রম সম্পর্কিত রিসোর্স', 'icon' => 'book', 'color' => '#3B82F6', 'sort_order' => 1, 'is_active' => true],
            ['name' => 'শিক্ষক প্রশিক্ষণ', 'slug' => 'shikkhak-proshikkhon', 'description' => 'শিক্ষক প্রশিক্ষণ ও পেশাগত উন্নয়ন সামগ্রী', 'icon' => 'graduation-cap', 'color' => '#10B981', 'sort_order' => 2, 'is_active' => true],
            ['name' => 'শ্রেণি কার্যক্রম', 'slug' => 'shreni-karjokrom', 'description' => 'শ্রেণিকক্ষের কার্যক্রম ও পাঠ পরিকল্পনা', 'icon' => 'presentation', 'color' => '#F59E0B', 'sort_order' => 3, 'is_active' => true],
            ['name' => 'মূল্যায়ন', 'slug' => 'mullayon', 'description' => 'মূল্যায়ন পদ্ধতি ও নমুনা প্রশ্নপত্র', 'icon' => 'clipboard-check', 'color' => '#EF4444', 'sort_order' => 4, 'is_active' => true],
            ['name' => 'গবেষণা ও প্রকাশনা', 'slug' => 'gobeshona-o-prokashona', 'description' => 'গবেষণা প্রতিবেদন ও একাডেমিক প্রকাশনা', 'icon' => 'file-text', 'color' => '#8B5CF6', 'sort_order' => 5, 'is_active' => true],
            ['name' => 'প্রশাসনিক নির্দেশিকা', 'slug' => 'proshashonik-nirdeshika', 'description' => 'প্রশাসনিক নীতিমালা ও নির্দেশিকা', 'icon' => 'shield', 'color' => '#EC4899', 'sort_order' => 6, 'is_active' => true],
            ['name' => 'আইসিটি ও ডিজিটাল', 'slug' => 'ict-o-digital', 'description' => 'তথ্য ও যোগাযোগ প্রযুক্তি বিষয়ক রিসোর্স', 'icon' => 'monitor', 'color' => '#14B8A6', 'sort_order' => 7, 'is_active' => true],
            ['name' => 'অন্যান্য', 'slug' => 'onnanno', 'description' => 'অন্যান্য গুরুত্বপূর্ণ রিসোর্স', 'icon' => 'folder', 'color' => '#6B7280', 'sort_order' => 8, 'is_active' => true],
        ];

        foreach ($categories as $category) {
            ResourceCategory::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
