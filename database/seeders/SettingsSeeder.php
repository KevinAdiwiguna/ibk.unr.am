<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Support\ReferenceMedia;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['general', 'string', 'site_name', 'Ida Bagus Ketut Widiartha, Ph.D.'],
            ['general', 'text', 'site_description', 'Academic website of Ida Bagus Ketut Widiartha, Ph.D. — research in artificial intelligence, computer vision, smart systems, and technology management at the University of Mataram.'],
            ['general', 'string', 'site_url', config('app.url')],
            ['general', 'string', 'default_language', 'en'],
            ['general', 'text', 'copyright', '© '.date('Y').' Ida Bagus Ketut Widiartha. All rights reserved.'],
            ['general', 'string', 'credit_label', 'kitacode.dev'],
            ['general', 'string', 'credit_url', 'https://kitacode.dev'],

            ['seo', 'string', 'meta_title', 'Ida Bagus Ketut Widiartha, Ph.D. — Lecturer & Researcher'],
            ['seo', 'text', 'meta_description', 'Academic website of Ida Bagus Ketut Widiartha, Ph.D. — research in artificial intelligence, computer vision, smart systems, and technology management at the University of Mataram.'],
            ['seo', 'text', 'meta_keywords', 'Ida Bagus Ketut Widiartha,IBK Widiartha,University of Mataram,Informatics Engineering,artificial intelligence,computer vision,smart systems,smart city digital convergence,Internet of Things,technology management,academic publications,Indonesia'],
            ['seo', 'string', 'robots', 'index, follow'],
            ['seo', 'media', 'og_image_id', (string) ReferenceMedia::og()?->id],

            ['appearance', 'string', 'accent_light', '#a94f22'],
            ['appearance', 'string', 'accent_dark', '#df9865'],
            ['appearance', 'string', 'background_light', '#f1ece1'],
            ['appearance', 'string', 'background_dark', '#0b0d0b'],
            ['appearance', 'string', 'theme_mode', 'auto'],
            ['appearance', 'string', 'display_font', 'serif'],

            ['stats', 'string', 'gs_h_index', '10'],
            ['stats', 'string', 'scopus_h_index', '5'],
            ['stats', 'string', 'ip_records', '7'],
            ['stats', 'string', 'ip_granted', '6'],

            ['home', 'media', 'hero_main_media_id', (string) ReferenceMedia::id('profile/Ida-Bagus-Widiartha.webp')],
            ['home', 'media', 'hero_secondary_media_id', (string) ReferenceMedia::id('profile/Ida-Bagus-Widiartha-warm.webp')],
            ['home', 'media', 'hero_tertiary_media_id', (string) ReferenceMedia::id('profile/hero-b.jpg')],
            ['home', 'string', 'hero_note_title', 'Technology Management, Economics & Policy'],
            ['home', 'string', 'hero_note_subtitle', 'Smart City Digital Convergence'],
            ['home', 'string', 'hero_meta_location', 'Mataram, Lombok, Indonesia'],
            ['home', 'string', 'hero_meta_degree', 'Ph.D., Seoul National University'],
        ];

        foreach ($settings as [$group, $type, $key, $value]) {
            Setting::updateOrCreate(
                ['key' => $group.'.'.$key],
                ['group' => $group, 'type' => $type, 'value' => $value],
            );
        }
    }
}
