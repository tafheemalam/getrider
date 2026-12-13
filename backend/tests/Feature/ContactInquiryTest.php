<?php

namespace Tests\Feature;

use App\Mail\NewContactInquiry;
use App\Models\ContactInquiry;
use App\Models\SiteSetting;
use Database\Seeders\SiteSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactInquiryTest extends TestCase
{
    use RefreshDatabase;

    private array $valid = [
        'name' => 'Ayesha Khan',
        'phone' => '0300 1234567',
        'email' => 'ayesha@example.com',
        'subject' => 'Document pickup',
        'message' => 'Please pick up a file from Clifton and deliver it to PECHS.',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SiteSettingSeeder::class);
    }

    public function test_valid_inquiry_is_stored_as_new(): void
    {
        $this->postJson('/api/v1/contact', $this->valid)->assertCreated()->assertJsonStructure(['message']);

        $this->assertDatabaseHas('contact_inquiries', [
            'name' => 'Ayesha Khan',
            'phone' => '0300 1234567',
            'status' => 'new',
        ]);
    }

    public function test_email_is_optional(): void
    {
        $this->postJson('/api/v1/contact', [...$this->valid, 'email' => ''])->assertCreated();
    }

    public function test_validation_errors(): void
    {
        $this->postJson('/api/v1/contact', ['name' => '', 'phone' => 'call me', 'email' => 'nope'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'phone', 'email', 'subject', 'message']);
    }

    public function test_html_is_stripped_from_input(): void
    {
        $this->postJson('/api/v1/contact', [...$this->valid, 'message' => '<script>alert(1)</script>Hello rider team'])->assertCreated();

        $this->assertSame('alert(1)Hello rider team', ContactInquiry::first()->message);
    }

    public function test_honeypot_submissions_are_silently_discarded(): void
    {
        $this->postJson('/api/v1/contact', [...$this->valid, 'website' => 'http://spam.example'])->assertCreated();

        $this->assertDatabaseCount('contact_inquiries', 0);
    }

    public function test_submissions_are_rate_limited(): void
    {
        $limit = config('getrider.contact.per_minute');
        for ($i = 0; $i < $limit; $i++) {
            $this->postJson('/api/v1/contact', $this->valid)->assertCreated();
        }

        $this->postJson('/api/v1/contact', $this->valid)->assertStatus(429);
    }

    public function test_owner_is_emailed_when_notifications_are_enabled(): void
    {
        Mail::fake();
        SiteSetting::put('inquiry_notify_enabled', true, 'config', 'boolean');
        SiteSetting::put('inquiry_notify_email', 'owner@example.com', 'config', 'email');

        $this->postJson('/api/v1/contact', $this->valid)->assertCreated();

        Mail::assertSent(NewContactInquiry::class, fn ($mail) => $mail->hasTo('owner@example.com'));
    }

    public function test_no_email_when_notifications_are_disabled(): void
    {
        Mail::fake();

        $this->postJson('/api/v1/contact', $this->valid)->assertCreated();

        Mail::assertNothingSent();
    }
}
