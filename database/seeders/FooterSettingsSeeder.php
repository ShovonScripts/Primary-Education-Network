<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class FooterSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'footer_about_text', 'value' => 'Primary Education Network (PEN) is a digital platform dedicated to improving primary education in Bangladesh.', 'group' => 'footer', 'type' => 'string', 'label' => 'Footer About Text'],
            ['key' => 'footer_email', 'value' => 'info@pen.edu.bd', 'group' => 'footer', 'type' => 'string', 'label' => 'Footer Email'],
            ['key' => 'footer_phone', 'value' => '+৮৮০ ১২৩৪ ৫৬৭৮৯০', 'group' => 'footer', 'type' => 'string', 'label' => 'Footer Phone'],
            ['key' => 'footer_address', 'value' => 'Dhaka, Bangladesh', 'group' => 'footer', 'type' => 'string', 'label' => 'Footer Address'],
            ['key' => 'footer_copyright_text', 'value' => '', 'group' => 'footer', 'type' => 'string', 'label' => 'Footer Copyright Text'],
            ['key' => 'footer_privacy_url', 'value' => '#', 'group' => 'footer', 'type' => 'string', 'label' => 'Privacy Policy URL'],
            ['key' => 'footer_terms_url', 'value' => '#', 'group' => 'footer', 'type' => 'string', 'label' => 'Terms of Service URL'],
            ['key' => 'footer_accessibility_url', 'value' => '#', 'group' => 'footer', 'type' => 'string', 'label' => 'Accessibility URL'],
        ];

        foreach ($settings as $setting) {
            Setting::setValue($setting['key'], $setting['value'], $setting['group'], $setting['type']);
            Setting::where('key', $setting['key'])->update(['label' => $setting['label']]);
        }
    }
}
