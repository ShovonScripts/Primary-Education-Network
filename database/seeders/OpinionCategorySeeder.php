<?php

namespace Database\Seeders;

use App\Models\OpinionCategory;
use Illuminate\Database\Seeder;

class OpinionCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Education Quality',
                'name_bn' => 'শিক্ষার গুণগত মান',
                'slug' => 'education-quality',
                'description' => 'শিক্ষার গুণগত মান উন্নয়ন নিয়ে মতামত',
                'icon' => 'graduation-cap',
                'color' => '#0B6B4B',
                'sort_order' => 1,
            ],
            [
                'name' => 'Lesson Planning',
                'name_bn' => 'পাঠ পরিকল্পনা',
                'slug' => 'lesson-planning',
                'description' => 'পাঠ পরিকল্পনা ও শিক্ষণ পদ্ধতি নিয়ে আলোচনা',
                'icon' => 'book-open',
                'color' => '#3B82F6',
                'sort_order' => 2,
            ],
            [
                'name' => 'Student Assessment',
                'name_bn' => 'শিক্ষার্থী মূল্যায়ন',
                'slug' => 'student-assessment',
                'description' => 'শিক্ষার্থীদের মূল্যায়ন পদ্ধতি নিয়ে মতামত',
                'icon' => 'clipboard-check',
                'color' => '#8B5CF6',
                'sort_order' => 3,
            ],
            [
                'name' => 'Technology',
                'name_bn' => 'প্রযুক্তি ও শিক্ষা',
                'slug' => 'technology',
                'description' => 'শিক্ষায় প্রযুক্তির ব্যবহার নিয়ে আলোচনা',
                'icon' => 'laptop',
                'color' => '#C8952E',
                'sort_order' => 4,
            ],
            [
                'name' => 'Teacher Training',
                'name_bn' => 'শিক্ষক প্রশিক্ষণ',
                'slug' => 'teacher-training',
                'description' => 'শিক্ষক প্রশিক্ষণ কর্মসূচি নিয়ে মতামত',
                'icon' => 'users',
                'color' => '#22C55E',
                'sort_order' => 5,
            ],
            [
                'name' => 'Child Education',
                'name_bn' => 'শিশু শিক্ষা',
                'slug' => 'child-education',
                'description' => 'প্রাক-প্রাথমিক ও শিশু শিক্ষা নিয়ে আলোচনা',
                'icon' => 'heart',
                'color' => '#EC4899',
                'sort_order' => 6,
            ],
            [
                'name' => 'Special Education',
                'name_bn' => 'বিশেষ শিক্ষা',
                'slug' => 'special-education',
                'description' => 'বিশেষ চাহিদাসম্পন্ন শিক্ষার্থীদের শিক্ষা নিয়ে মতামত',
                'icon' => 'star',
                'color' => '#F59E0B',
                'sort_order' => 7,
            ],
            [
                'name' => 'Education Administration',
                'name_bn' => 'শিক্ষা প্রশাসন',
                'slug' => 'education-administration',
                'description' => 'শিক্ষা প্রশাসন ও ব্যবস্থাপনা নিয়ে আলোচনা',
                'icon' => 'building',
                'color' => '#64748B',
                'sort_order' => 8,
            ],
            [
                'name' => 'Other',
                'name_bn' => 'অন্যান্য',
                'slug' => 'other',
                'description' => 'অন্যান্য বিষয় নিয়ে মতামত',
                'icon' => 'more-horizontal',
                'color' => '#94A3B8',
                'sort_order' => 9,
            ],
        ];

        foreach ($categories as $category) {
            OpinionCategory::create($category);
        }
    }
}
