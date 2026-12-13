<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Services\SiteContent;
use App\Support\FrontendAssets;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SiteController extends Controller
{
    public function __construct(private readonly SiteContent $content) {}

    public function home(Request $request): Response
    {
        $isAdmin = (bool) $request->user()?->is_active;

        if ($this->content->isInMaintenance() && ! $isAdmin) {
            return $this->maintenance();
        }

        return response()->view('site', [
            'payload' => $this->content->payload(),
            'seo' => $this->content->seo('home'),
            'assets' => FrontendAssets::entry(),
            'previewingMaintenance' => $this->content->isInMaintenance(),
        ]);
    }

    public function sitemap(): Response
    {
        $lastModified = collect([
            \App\Models\HomepageSection::max('updated_at'),
            \App\Models\Service::max('updated_at'),
            \App\Models\SiteSetting::max('updated_at'),
            \App\Models\SeoSetting::max('updated_at'),
        ])->filter()->max();

        $urls = [[
            'loc' => \App\Models\SeoSetting::forPage('home')->canonical_url ?: rtrim(url('/'), '/').'/',
            'lastmod' => $lastModified ? \Illuminate\Support\Carbon::parse($lastModified)->toAtomString() : now()->toAtomString(),
            'changefreq' => 'weekly',
            'priority' => '1.0',
        ]];

        // The XML declaration is added here, not in the Blade view: with short_open_tag=On
        // (common on hosting and in the official PHP Docker image) PHP would treat '<?xml' as code.
        $xml = '<'.'?xml version="1.0" encoding="UTF-8"?'.'>'."\n".view('seo.sitemap', ['urls' => $urls])->render();

        return response($xml)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $lines = app()->isProduction()
            ? ['User-agent: *', 'Allow: /', 'Disallow: /admin', 'Disallow: /api/']
            // Keep local / staging copies out of search results.
            : ['User-agent: *', 'Disallow: /'];

        $lines[] = '';
        $lines[] = 'Sitemap: '.url('/sitemap.xml');

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    private function maintenance(): Response
    {
        $s = SiteSetting::allValues();

        return response()->view('maintenance', [
            'companyName' => $s['company_name'],
            'message' => $s['maintenance_message'],
            'phone' => $s['phone'],
            'phoneLink' => \App\Support\Phone::e164($s['phone']),
            'whatsapp' => \App\Support\Phone::whatsappLink($s['whatsapp_number'], $s['whatsapp_message']),
        ], 503)->header('Retry-After', '3600');
    }
}
