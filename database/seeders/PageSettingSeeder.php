<?php

namespace Database\Seeders;

use App\Models\PageSetting;
use Illuminate\Database\Seeder;

class PageSettingSeeder extends Seeder
{
    private array $defaults = [
        'home' => [
            'hero_title' => 'Welcome to ProDo',
            'hero_subtitle' => 'Empowering Education Through Technology',
            'hero_description' => 'Join us in transforming the way students learn and teachers teach with innovative digital solutions.',
            'show_hero' => true,
            'show_breadcrumb' => false,
            'layout' => 'default',
        ],
        'about' => [
            'hero_title' => 'About Us',
            'hero_subtitle' => 'Our Mission & Vision',
            'hero_description' => 'Discover who we are, what we stand for, and how we are making a difference in education.',
            'show_hero' => true,
            'show_breadcrumb' => true,
            'layout' => 'default',
        ],
        'contact' => [
            'hero_title' => 'Contact Us',
            'hero_subtitle' => 'We\'d Love to Hear From You',
            'hero_description' => 'Get in touch with our team for inquiries, partnerships, or support.',
            'show_hero' => true,
            'show_breadcrumb' => true,
            'layout' => 'default',
        ],
        'events' => [
            'hero_title' => 'Events',
            'hero_subtitle' => 'Upcoming Programs & Activities',
            'hero_description' => 'Stay updated with our latest events, workshops, and educational programs.',
            'show_hero' => true,
            'show_breadcrumb' => true,
            'layout' => 'default',
        ],
        'resources' => [
            'hero_title' => 'Resources',
            'hero_subtitle' => 'Learning Materials & Guides',
            'hero_description' => 'Access a curated collection of educational resources, articles, and study materials.',
            'show_hero' => true,
            'show_breadcrumb' => true,
            'layout' => 'default',
        ],
        'activities' => [
            'hero_title' => 'Activities',
            'hero_subtitle' => 'What We Do',
            'hero_description' => 'Explore our ongoing projects, initiatives, and community programs.',
            'show_hero' => true,
            'show_breadcrumb' => true,
            'layout' => 'default',
        ],
        'committee' => [
            'hero_title' => 'Committee',
            'hero_subtitle' => 'Our Leadership Team',
            'hero_description' => 'Meet the dedicated individuals leading our organization forward.',
            'show_hero' => true,
            'show_breadcrumb' => true,
            'layout' => 'default',
        ],
        'gallery' => [
            'hero_title' => 'Gallery',
            'hero_subtitle' => 'Moments & Memories',
            'hero_description' => 'Browse through our photo gallery capturing the best moments from our events.',
            'show_hero' => true,
            'show_breadcrumb' => true,
            'layout' => 'default',
        ],
        'login' => [
            'hero_title' => 'Sign In',
            'hero_subtitle' => null,
            'hero_description' => null,
            'show_hero' => false,
            'show_breadcrumb' => false,
            'layout' => 'full-width',
        ],
        'register' => [
            'hero_title' => 'Create Account',
            'hero_subtitle' => null,
            'hero_description' => null,
            'show_hero' => false,
            'show_breadcrumb' => false,
            'layout' => 'full-width',
        ],
        'opinions' => [
            'hero_title' => 'Opinions',
            'hero_subtitle' => 'Thoughts & Insights',
            'hero_description' => 'Read articles, opinions, and perspectives from our community members.',
            'show_hero' => true,
            'show_breadcrumb' => true,
            'layout' => 'default',
        ],
        'terms' => [
            'hero_title' => 'Terms & Conditions',
            'hero_subtitle' => null,
            'hero_description' => 'Read our terms and conditions for using the platform.',
            'show_hero' => true,
            'show_breadcrumb' => true,
            'layout' => 'default',
        ],
        'privacy' => [
            'hero_title' => 'Privacy Policy',
            'hero_subtitle' => null,
            'hero_description' => 'Learn how we collect, use, and protect your personal data.',
            'show_hero' => true,
            'show_breadcrumb' => true,
            'layout' => 'default',
        ],
        'search' => [
            'hero_title' => 'Search Results',
            'hero_subtitle' => null,
            'hero_description' => 'Find opinions, events, resources, teachers, and more across our platform.',
            'show_hero' => true,
            'show_breadcrumb' => true,
            'layout' => 'default',
        ],
    ];

    public function run(): void
    {
        foreach ($this->defaults as $pageKey => $data) {
            PageSetting::updateOrCreate(
                ['page_key' => $pageKey],
                array_merge($data, [
                    'sidebar_position' => 'right',
                    'is_active' => true,
                    'custom_css' => null,
                    'custom_js_head' => null,
                    'custom_js_footer' => null,
                    'sections' => null,
                ])
            );
        }

        $this->command->info('Seeded ' . count($this->defaults) . ' page settings.');
    }
}
