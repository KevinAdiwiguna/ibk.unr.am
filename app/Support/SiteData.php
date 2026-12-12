<?php

namespace App\Support;

use App\Models\Media;
use App\Models\Page;
use App\Models\Profile;
use App\Models\Setting;
use App\Models\SocialLink;

class SiteData
{
    /**
     * Shared public-site context, resolved once per request.
     *
     * @return array<string, mixed>
     */
    public static function all(): array
    {
        return once(function (): array {
            $ogMedia = null;
            $ogId = Setting::get('seo.og_image_id');

            if ($ogId) {
                $ogMedia = Media::find($ogId);
            }

            return [
                'profile' => Profile::current(),
                'socialLinks' => SocialLink::query()->visible()->with('icon')->get(),
                'navPages' => Page::query()->published()->orderBy('sort')->get()->keyBy('template'),
                'siteName' => Setting::get('general.site_name', config('app.name')),
                'siteDescription' => Setting::get('general.site_description'),
                'siteUrl' => Setting::get('general.site_url', config('app.url')),
                'copyright' => Setting::get('general.copyright'),
                'creditLabel' => Setting::get('general.credit_label', 'kitacode.dev'),
                'creditUrl' => Setting::get('general.credit_url', 'https://kitacode.dev'),
                'seoTitle' => Setting::get('seo.meta_title'),
                'seoDescription' => Setting::get('seo.meta_description'),
                'seoKeywords' => Setting::get('seo.meta_keywords'),
                'seoRobots' => Setting::get('seo.robots', 'index, follow'),
                'ogMedia' => $ogMedia,
                'appearance' => [
                    'mode' => Setting::get('appearance.theme_mode', 'auto'),
                    'accent_light' => Setting::get('appearance.accent_light', '#a94f22'),
                    'accent_dark' => Setting::get('appearance.accent_dark', '#df9865'),
                    'background_light' => Setting::get('appearance.background_light', '#f1ece1'),
                    'background_dark' => Setting::get('appearance.background_dark', '#0b0d0b'),
                    'display_font' => Setting::get('appearance.display_font', 'serif'),
                ],
            ];
        });
    }
}
