<?php

namespace Database\Seeders;

use App\Models\SeoMetadata;
use Illuminate\Database\Seeder;

class SeoMetadataSeeder extends Seeder
{
    public function run(): void
    {
        $entries = [
            [
                'page_key' => 'home',
                'meta_title' => 'Primary Education Network (PEN) — Improving Primary Education in Bangladesh',
                'meta_description' => 'Primary Education Network (PEN) is a digital platform connecting teachers, educators, and stakeholders to improve primary education across Bangladesh.',
                'meta_keywords' => 'primary education, Bangladesh, teachers, PEN, education network, school, curriculum',
                'og_type' => 'website',
            ],
            [
                'page_key' => 'about',
                'meta_title' => 'About Us — Primary Education Network (PEN)',
                'meta_description' => 'Learn about PEN\'s mission, vision, and the team working to transform primary education in Bangladesh.',
                'meta_keywords' => 'about PEN, mission, vision, education team, Bangladesh',
                'og_type' => 'website',
            ],
            [
                'page_key' => 'contact',
                'meta_title' => 'Contact Us — Primary Education Network (PEN)',
                'meta_description' => 'Get in touch with the PEN team. We\'d love to hear from you.',
                'meta_keywords' => 'contact PEN, email, phone, address, Dhaka',
                'og_type' => 'website',
            ],
            [
                'page_key' => 'events',
                'meta_title' => 'Events — Primary Education Network (PEN)',
                'meta_description' => 'Browse upcoming and past events organized by PEN for teachers and education professionals.',
                'meta_keywords' => 'events, workshops, training, seminars, education events Bangladesh',
                'og_type' => 'website',
            ],
            [
                'page_key' => 'resources',
                'meta_title' => 'Resource Center — Primary Education Network (PEN)',
                'meta_description' => 'Access a rich collection of educational resources, guidelines, templates, and materials for teachers.',
                'meta_keywords' => 'educational resources, PDF, documents, teacher guides, curriculum materials',
                'og_type' => 'website',
            ],
            [
                'page_key' => 'activities',
                'meta_title' => 'Activities — Primary Education Network (PEN)',
                'meta_description' => 'Explore the latest activities, programs, and initiatives by PEN.',
                'meta_keywords' => 'activities, programs, initiatives, PEN activities',
                'og_type' => 'website',
            ],
            [
                'page_key' => 'committee',
                'meta_title' => 'Executive Committee — Primary Education Network (PEN)',
                'meta_description' => 'Meet the executive committee and advisory board members of PEN.',
                'meta_keywords' => 'committee, executive board, advisory board, PEN leadership',
                'og_type' => 'website',
            ],
            [
                'page_key' => 'gallery',
                'meta_title' => 'Gallery — Primary Education Network (PEN)',
                'meta_description' => 'View photos and media from PEN events, workshops, and activities.',
                'meta_keywords' => 'gallery, photos, media, event photos, PEN gallery',
                'og_type' => 'website',
            ],
            [
                'page_key' => 'login',
                'meta_title' => 'Member Login — Primary Education Network (PEN)',
                'meta_description' => 'Login to your PEN member account to access resources, register for events, and more.',
                'meta_keywords' => 'login, member login, PEN login',
                'og_type' => 'website',
            ],
            [
                'page_key' => 'register',
                'meta_title' => 'Join PEN — Primary Education Network (PEN)',
                'meta_description' => 'Register as a member of PEN and connect with educators across Bangladesh.',
                'meta_keywords' => 'register, join, membership, educator registration',
                'og_type' => 'website',
            ],
            [
                'page_key' => 'opinions',
                'meta_title' => 'Opinions — Primary Education Network (PEN)',
                'meta_description' => 'Read and share opinions on primary education topics from educators across Bangladesh.',
                'meta_keywords' => 'opinions, articles, education opinions, teacher perspectives',
                'og_type' => 'website',
            ],
        ];

        foreach ($entries as $entry) {
            SeoMetadata::firstOrCreate(
                ['page_key' => $entry['page_key']],
                $entry
            );
        }

        $this->command->info('Seeded ' . count($entries) . ' SEO metadata entries.');
    }
}
