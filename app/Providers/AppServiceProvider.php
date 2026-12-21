<?php

namespace App\Providers;

use App\Models\Page;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        View::composer(['layouts.site', 'site.*'], function ($view): void {
            $settings = [];
            $headerPages = collect();
            $footerPages = collect();
            $footerLegalPages = collect();
            $socialLinks = collect();

            try {
                if (Schema::hasTable('site_settings')) {
                    $settings = SiteSetting::allCached();
                    $rawSocials = $settings['social_links'] ?? [];
                    if (is_array($rawSocials)) {
                        $socialLinks = collect($rawSocials)
                            ->filter(fn ($s): bool => is_array($s) && ! empty($s['url']) && ($s['is_active'] ?? false))
                            ->values();
                    }
                }

                if (Schema::hasTable('pages')) {
                    $allNavPages = Page::query()->published()->ordered()->get();
                    $headerPages = $allNavPages->where('show_in_header', true)->values();
                    $footerPages = $allNavPages->where('show_in_footer', true)->where('footer_group', 'pages')->values();
                    $footerLegalPages = $allNavPages->where('show_in_footer', true)->where('footer_group', 'legal')->values();
                }
            } catch (Throwable) {
                // Kurulum öncesi veya migration sırasında güvenli fallback
            }

            $view->with([
                'siteSettings' => $settings,
                'headerPages' => $headerPages,
                'footerPages' => $footerPages,
                'footerLegalPages' => $footerLegalPages,
                'socialLinks' => $socialLinks,
            ]);
        });
    }
}
