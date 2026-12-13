<?php

namespace Tests\Feature;

use App\Models\ContactInquiry;
use App\Models\HomepageSection;
use App\Models\SeoSetting;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');
        $this->admin = User::factory()->create();
        $this->actingAs($this->admin);
    }

    public function test_all_admin_pages_load(): void
    {
        $service = Service::first();
        $testimonial = Testimonial::first();
        $inquiry = ContactInquiry::create(['name' => 'A', 'phone' => '03001234567', 'subject' => 'S', 'message' => 'Hello']);

        foreach ([
            '/admin', '/admin/profile', '/admin/homepage', '/admin/homepage/hero', '/admin/homepage/how_it_works',
            '/admin/services', '/admin/services/create', "/admin/services/{$service->id}/edit",
            '/admin/testimonials', '/admin/testimonials/create', "/admin/testimonials/{$testimonial->id}/edit",
            '/admin/inquiries', "/admin/inquiries/{$inquiry->id}", '/admin/seo',
            '/admin/settings/general', '/admin/settings/social', '/admin/settings/footer', '/admin/settings/config',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_general_settings_update_including_logo(): void
    {
        $this->put('/admin/settings/general', [
            'company_name' => 'GetRider',
            'tagline' => 'One Rider. Every Delivery.',
            'phone' => '0312 3333949',
            'whatsapp_number' => '0312 3333949',
            'email' => 'hello@getrider.pk',
            'address' => 'Karachi, Pakistan',
            'header_button_label' => 'Book a Rider',
            'logo' => UploadedFile::fake()->image('logo.png', 400, 100),
        ])->assertSessionHas('success');

        $this->assertSame('One Rider. Every Delivery.', SiteSetting::get('tagline'));
        Storage::disk('public')->assertExists(SiteSetting::get('logo'));
        $this->getJson('/api/v1/site')->assertJsonPath('data.site.email', 'hello@getrider.pk');
    }

    public function test_settings_reject_unsafe_urls_and_files(): void
    {
        $this->put('/admin/settings/social', ['social_facebook' => 'javascript:alert(1)'])->assertSessionHasErrors('social_facebook');

        $this->put('/admin/settings/config', [
            'maps_embed_url' => 'https://evil.example.com/embed',
            'whatsapp_message' => 'Hi',
            'contact_success_message' => 'Thanks',
        ])->assertSessionHasErrors('maps_embed_url');

        $this->put('/admin/settings/general', [
            'company_name' => 'GetRider', 'phone' => '0312', 'whatsapp_number' => '0312', 'address' => 'Karachi',
            'header_button_label' => 'Book',
            'logo' => UploadedFile::fake()->create('shell.php', 10, 'application/x-php'),
        ])->assertSessionHasErrors('logo');
    }

    public function test_maintenance_toggle_from_configuration(): void
    {
        $this->put('/admin/settings/config', [
            'maps_embed_url' => 'https://www.google.com/maps/embed?pb=abc',
            'whatsapp_message' => 'Hello GetRider',
            'contact_success_message' => 'Thanks',
            'maintenance_mode' => '1',
        ])->assertSessionHas('success');

        $this->assertTrue(SiteSetting::bool('maintenance_mode'));
        // Logged-in admins can still preview the site.
        $this->get('/')->assertOk()->assertSee('Maintenance mode is ON');
    }

    public function test_homepage_section_update_with_items(): void
    {
        $this->put('/admin/homepage/how_it_works', [
            'eyebrow' => 'Steps',
            'heading' => 'Three easy steps',
            'content' => 'Intro',
            'items' => [
                ['icon' => 'message', 'title' => 'Message us', 'description' => 'On WhatsApp'],
                ['icon' => '', 'title' => '', 'description' => ''], // empty row is dropped
                ['icon' => 'bike', 'title' => 'We pick up', 'description' => ''],
            ],
            'is_active' => '1',
        ])->assertRedirect();

        $section = HomepageSection::where('key', 'how_it_works')->first();
        $this->assertSame('Three easy steps', $section->heading);
        $this->assertCount(2, $section->items);
    }

    public function test_hero_section_cannot_be_hidden_and_accepts_image(): void
    {
        $this->put('/admin/homepage/hero', [
            'heading' => 'New hero',
            'image' => UploadedFile::fake()->image('hero.jpg', 2400, 1600),
            'is_active' => '0',
        ])->assertRedirect();

        $hero = HomepageSection::where('key', 'hero')->first();
        $this->assertTrue($hero->is_active);
        $this->assertStringEndsWith('.webp', $hero->image); // optimised
        Storage::disk('public')->assertExists($hero->image);
    }

    public function test_service_crud_toggle_and_reorder(): void
    {
        $this->post('/admin/services', [
            'title' => 'Medicine Pickup',
            'icon' => 'package',
            'short_description' => 'Pick up items from pharmacies.',
            'features_text' => "Pharmacy pickups\n\nPrescriptions",
            'button_label' => 'Book Now',
            'sort_order' => 99,
            'is_active' => '1',
            'image' => UploadedFile::fake()->image('service.png', 800, 600),
        ])->assertRedirect(route('admin.services.index'));

        $service = Service::where('title', 'Medicine Pickup')->firstOrFail();
        $this->assertSame('medicine-pickup', $service->slug);
        $this->assertSame(['Pharmacy pickups', 'Prescriptions'], $service->features);

        $this->put("/admin/services/{$service->id}", [
            'title' => 'Pharmacy Pickup',
            'short_description' => 'Updated',
            'features_text' => '',
            'sort_order' => 99,
            'is_active' => '1',
            'remove_image' => '1',
        ])->assertRedirect();
        $this->assertNull($service->fresh()->image);
        $this->assertSame('pharmacy-pickup', $service->fresh()->slug);

        $this->patch("/admin/services/{$service->id}/toggle");
        $this->assertFalse($service->fresh()->is_active);
        $this->getJson('/api/v1/site')->assertJsonCount(6, 'data.services');

        $first = Service::ordered()->first();
        $second = Service::ordered()->skip(1)->first();
        $this->patch("/admin/services/{$second->id}/move", ['direction' => 'up']);
        $this->assertSame($second->id, Service::ordered()->first()->id);
        $this->assertSame($first->id, Service::ordered()->skip(1)->first()->id);

        $this->delete("/admin/services/{$service->id}")->assertRedirect();
        $this->assertModelMissing($service);
    }

    public function test_testimonial_crud_and_visibility(): void
    {
        $this->post('/admin/testimonials', [
            'name' => 'Real Customer',
            'message' => 'Great service.',
            'rating' => 5,
            'is_active' => '1',
        ])->assertRedirect();

        $this->getJson('/api/v1/site')->assertJsonCount(1, 'data.testimonials');

        $t = Testimonial::where('name', 'Real Customer')->first();
        $this->patch("/admin/testimonials/{$t->id}/toggle");
        $this->getJson('/api/v1/site')->assertJsonCount(0, 'data.testimonials');

        $this->delete("/admin/testimonials/{$t->id}");
        $this->assertModelMissing($t);
    }

    public function test_inquiry_search_filter_status_and_delete(): void
    {
        $a = ContactInquiry::create(['name' => 'Bilal', 'phone' => '03001112222', 'subject' => 'Food order', 'message' => 'Biryani delivery']);
        ContactInquiry::create(['name' => 'Sara', 'phone' => '03003334444', 'subject' => 'Documents', 'message' => 'Files', 'status' => 'resolved']);

        $this->get('/admin/inquiries?q=Biryani')->assertSee('Bilal')->assertDontSee('Sara');
        $this->get('/admin/inquiries?status=resolved')->assertSee('Sara')->assertDontSee('Bilal');

        $this->put("/admin/inquiries/{$a->id}", ['status' => 'contacted', 'admin_notes' => 'Called back'])->assertSessionHas('success');
        $this->assertSame('contacted', $a->fresh()->status);
        $this->assertNotNull($a->fresh()->status_changed_at);

        $this->put("/admin/inquiries/{$a->id}", ['status' => 'bogus'])->assertSessionHasErrors('status');

        $this->delete("/admin/inquiries/{$a->id}")->assertRedirect(route('admin.inquiries.index'));
        $this->assertModelMissing($a);
    }

    public function test_seo_settings_update_is_rendered_on_home_page(): void
    {
        $this->put('/admin/seo', [
            'meta_title' => 'Delivery Service in Karachi | GetRider',
            'meta_description' => 'Book a rider in Karachi.',
            'meta_keywords' => 'rider service in Karachi',
            'robots' => 'index, follow',
            'og_image' => UploadedFile::fake()->image('og.jpg', 1200, 630),
        ])->assertSessionHas('success');

        $this->assertNotNull(SeoSetting::forPage('home')->og_image);
        $this->get('/')->assertSee('<title>Delivery Service in Karachi | GetRider</title>', false);
    }

    public function test_profile_update(): void
    {
        $this->put('/admin/profile', ['name' => 'Owner', 'email' => 'owner@getrider.pk'])->assertSessionHas('success');
        $this->assertSame('owner@getrider.pk', $this->admin->fresh()->email);
    }
}
