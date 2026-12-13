<?php

namespace App\Services;

use App\Models\HomepageSection;
use App\Models\SeoSetting;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Support\Media;
use App\Support\Phone;
use Illuminate\Support\Facades\Cache;

/**
 * Builds the public website payload (everything the React app renders)
 * and the SEO data the server injects into the HTML. Cached until an admin
 * changes content (see FlushesSiteCache).
 */
class SiteContent
{
    public const CACHE_KEY = 'getrider.site_payload';

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        SiteSetting::flushCache();
    }

    public function payload(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, fn () => $this->build());
    }

    public function isInMaintenance(): bool
    {
        return SiteSetting::bool('maintenance_mode');
    }

    private function build(): array
    {
        $s = SiteSetting::allValues();

        $sections = HomepageSection::query()->orderBy('sort_order')->get()
            ->mapWithKeys(fn (HomepageSection $section) => [$section->key => $section->toPublicArray()])
            ->all();

        $social = collect([
            'facebook' => $s['social_facebook'] ?? null,
            'instagram' => $s['social_instagram'] ?? null,
            'tiktok' => $s['social_tiktok'] ?? null,
            'x' => $s['social_x'] ?? null,
            'linkedin' => $s['social_linkedin'] ?? null,
            'youtube' => $s['social_youtube'] ?? null,
        ])->filter()->all();

        $phone = $s['phone'] ?? '';

        return [
            'site' => [
                'company_name' => $s['company_name'],
                'tagline' => $s['tagline'],
                'logo' => Media::url($s['logo'] ?? null),
                'favicon' => Media::url($s['favicon'] ?? null),
                'phone' => $phone,
                'phone_link' => Phone::e164($phone),
                'whatsapp_number' => Phone::toInternational($s['whatsapp_number'] ?? $phone),
                'whatsapp_message' => $s['whatsapp_message'],
                'email' => $s['email'],
                'address' => $s['address'],
                'header_button_label' => $s['header_button_label'],
                'maps_embed_url' => $s['maps_embed_url'],
                'contact_success_message' => $s['contact_success_message'],
                'social' => $social,
            ],
            'footer' => [
                'description' => $s['footer_description'],
                'phone' => $s['footer_phone'] ?: $phone,
                'phone_link' => Phone::e164($s['footer_phone'] ?: $phone),
                'email' => $s['footer_email'] ?: $s['email'],
                'address' => $s['footer_address'] ?: $s['address'],
                'copyright' => str_replace('{year}', date('Y'), (string) $s['copyright_text']),
            ],
            'sections' => $sections,
            'services' => Service::active()->ordered()->get()->map->toPublicArray()->all(),
            'testimonials' => Testimonial::active()->ordered()->get()->map->toPublicArray()->all(),
            'icons' => array_keys(config('getrider.icons')),
        ];
    }

    /** Meta tags and JSON-LD for the given page. */
    public function seo(string $page = 'home'): array
    {
        $payload = $this->payload();
        $site = $payload['site'];
        $seo = SeoSetting::forPage($page);

        $title = $seo->meta_title ?: $site['company_name'].' | Rider & Delivery Service in Karachi';
        $description = $seo->meta_description
            ?: 'GetRider is an all-in-one rider and delivery service in Karachi for food, documents, parcels, shopping and business deliveries. Book on WhatsApp or call.';
        $canonical = $seo->canonical_url ?: rtrim(url('/'), '/').'/';
        $ogImage = Media::absoluteUrl($seo->og_image)
            ?: Media::absoluteUrl($payload['sections']['hero']['image'] ?? null)
            ?: url('/images/og-default.png');

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => $seo->meta_keywords,
            'canonical' => $canonical,
            'robots' => $seo->robots ?: 'index, follow',
            'og_title' => $seo->og_title ?: $title,
            'og_description' => $seo->og_description ?: $description,
            'og_image' => $ogImage,
            'favicon' => $site['favicon'],
            'json_ld' => $this->structuredData($payload, $canonical, $description, $ogImage),
        ];
    }

    private function structuredData(array $payload, string $url, string $description, string $logoFallback): array
    {
        $site = $payload['site'];

        $business = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            '@id' => $url.'#business',
            'name' => $site['company_name'],
            'description' => $description,
            'url' => $url,
            'telephone' => $site['phone_link'],
            'image' => $logoFallback,
            'logo' => url($site['logo'] ?: \App\Support\Branding::LOGO_FULL),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $site['address'],
                'addressLocality' => 'Karachi',
                'addressRegion' => 'Sindh',
                'addressCountry' => 'PK',
            ],
            'areaServed' => ['@type' => 'City', 'name' => 'Karachi'],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => $site['phone_link'],
                'contactType' => 'customer service',
                'areaServed' => 'PK',
                'availableLanguage' => ['English', 'Urdu'],
            ],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Delivery services',
                'itemListElement' => array_map(fn ($service) => [
                    '@type' => 'Offer',
                    'itemOffered' => [
                        '@type' => 'Service',
                        'name' => $service['title'],
                        'description' => $service['short_description'],
                        'areaServed' => 'Karachi',
                    ],
                ], $payload['services']),
            ],
        ];

        if ($site['email']) {
            $business['email'] = $site['email'];
        }
        if ($site['social']) {
            $business['sameAs'] = array_values($site['social']);
        }

        $website = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $site['company_name'],
            'url' => $url,
        ];

        return [$business, $website];
    }
}
