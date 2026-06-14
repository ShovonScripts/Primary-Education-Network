<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'প্রাথমিক শিক্ষা নেটওয়ার্ক', 'group' => 'general', 'type' => 'string', 'label' => 'Site Name'],
            ['key' => 'site_description', 'value' => 'বাংলাদেশের প্রাথমিক শিক্ষার মানোন্নয়নে নিবেদিত একটি ডিজিটাল প্ল্যাটফর্ম', 'group' => 'general', 'type' => 'string', 'label' => 'Site Description'],
            ['key' => 'site_email', 'value' => 'info@pen.gov.bd', 'group' => 'general', 'type' => 'string', 'label' => 'Site Email'],
            ['key' => 'site_phone', 'value' => '+৮৮০ ১২৩৪ ৫৬৭৮৯০', 'group' => 'general', 'type' => 'string', 'label' => 'Phone Number'],
            ['key' => 'site_address', 'value' => 'ঢাকা, বাংলাদেশ', 'group' => 'general', 'type' => 'string', 'label' => 'Address'],
            ['key' => 'registration_open', 'value' => 'true', 'group' => 'system', 'type' => 'boolean', 'label' => 'Registration Open'],
            ['key' => 'require_approval', 'value' => 'true', 'group' => 'system', 'type' => 'boolean', 'label' => 'Require Approval'],
            ['key' => 'maintenance_mode', 'value' => 'false', 'group' => 'system', 'type' => 'boolean', 'label' => 'Maintenance Mode'],
            ['key' => 'items_per_page', 'value' => '20', 'group' => 'system', 'type' => 'integer', 'label' => 'Items Per Page'],
            ['key' => 'meta_title', 'value' => 'প্রাথমিক শিক্ষা নেটওয়ার্ক | PEN Bangladesh', 'group' => 'seo', 'type' => 'string', 'label' => 'Meta Title'],
            ['key' => 'meta_description', 'value' => 'প্রাথমিক শিক্ষা নেটওয়ার্ক - বাংলাদেশের প্রাথমিক শিক্ষার মানোন্নয়নে নিবেদিত একটি ডিজিটাল প্ল্যাটফর্ম', 'group' => 'seo', 'type' => 'string', 'label' => 'Meta Description'],
            ['key' => 'google_analytics_id', 'value' => '', 'group' => 'seo', 'type' => 'string', 'label' => 'Google Analytics ID'],
            ['key' => 'primary_color', 'value' => '#166534', 'group' => 'appearance', 'type' => 'string', 'label' => 'Primary Color'],
            ['key' => 'logo_path', 'value' => '', 'group' => 'appearance', 'type' => 'string', 'label' => 'Header Logo'],
            ['key' => 'footer_logo_path', 'value' => '', 'group' => 'appearance', 'type' => 'string', 'label' => 'Footer Logo'],
            ['key' => 'favicon_path', 'value' => '', 'group' => 'appearance', 'type' => 'string', 'label' => 'Favicon'],
            ['key' => 'default_notification_channels', 'value' => '["mail","database"]', 'group' => 'notifications', 'type' => 'json', 'label' => 'Default Notification Channels'],
            ['key' => 'opinion_auto_approve', 'value' => 'false', 'group' => 'notifications', 'type' => 'boolean', 'label' => 'Auto Approve Opinions'],

            // Social Links
            ['key' => 'facebook_url', 'value' => '#', 'group' => 'social', 'type' => 'string', 'label' => 'Facebook URL'],
            ['key' => 'twitter_url', 'value' => '#', 'group' => 'social', 'type' => 'string', 'label' => 'X (Twitter) URL'],
            ['key' => 'linkedin_url', 'value' => '#', 'group' => 'social', 'type' => 'string', 'label' => 'LinkedIn URL'],
            ['key' => 'youtube_url', 'value' => '#', 'group' => 'social', 'type' => 'string', 'label' => 'YouTube URL'],
        ];

        foreach ($settings as $setting) {
            Setting::setValue($setting['key'], $setting['value'], $setting['group'], $setting['type']);
            Setting::where('key', $setting['key'])->update(['label' => $setting['label']]);
        }
    }
}
