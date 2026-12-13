<?php

namespace Tests\Feature;

use App\Models\HomepageSection;
use App\Models\SiteSetting;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_home_page_renders_seo_tags_structured_data_and_content(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<title>GetRider | Rider &amp; Delivery Service in Karachi</title>', false)
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('"@type":"LocalBusiness"', false)
            ->assertSee('"telephone":"+923123333949"', false)
            ->assertSee('window.__GETRIDER__', false)
            ->assertSee('Need Something Delivered?');
    }

    public function test_api_returns_site_payload_with_active_content_only(): void
    {
        $this->getJson('/api/v1/site')
            ->assertOk()
            ->assertJsonPath('data.site.whatsapp_number', '923123333949')
            ->assertJsonPath('data.site.phone_link', '+923123333949')
            ->assertJsonCount(6, 'data.services')
            ->assertJsonCount(0, 'data.testimonials') // samples are seeded disabled
            ->assertJsonPath('data.sections.hero.primary_button_label', 'Book a Rider')
            ->assertJsonCount(4, 'data.sections.how_it_works.items');
    }

    public function test_admin_edits_are_reflected_immediately(): void
    {
        $this->getJson('/api/v1/site'); // warm the cache

        HomepageSection::where('key', 'hero')->first()->update(['heading' => 'Updated heading']);

        $this->getJson('/api/v1/site')->assertJsonPath('data.sections.hero.heading', 'Updated heading');
    }

    public function test_maintenance_mode_hides_site_from_visitors(): void
    {
        SiteSetting::put('maintenance_mode', true, 'config', 'boolean');

        $this->get('/')->assertStatus(503)->assertSee('WhatsApp us');
        $this->getJson('/api/v1/site')->assertStatus(503)->assertJsonPath('maintenance', true);
    }

    public function test_sitemap_and_robots(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<loc>', false);

        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap:');
    }

    public function test_security_headers_are_present(): void
    {
        $this->get('/')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }
}
