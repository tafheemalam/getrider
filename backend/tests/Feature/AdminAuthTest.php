<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/services')->assertRedirect(route('admin.login'));
        $this->get('/admin/login')->assertOk()->assertSee('Admin login');
    }

    public function test_admin_can_log_in_and_out(): void
    {
        $user = User::factory()->create(['password' => 'Secret123']);

        $this->post('/admin/login', ['email' => $user->email, 'password' => 'Secret123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->last_login_at);

        $this->get('/admin')->assertOk()->assertSee('Total inquiries');

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create(['password' => 'Secret123']);

        $this->from('/admin/login')->post('/admin/login', ['email' => $user->email, 'password' => 'wrong'])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_is_throttled_after_repeated_failures(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => $user->email, 'password' => 'wrong']);
        }

        $this->post('/admin/login', ['email' => $user->email, 'password' => 'wrong'])
            ->assertSessionHasErrors('email');

        $this->assertStringContainsString('Too many login attempts', session('errors')->first('email'));
    }

    public function test_inactive_users_cannot_log_in(): void
    {
        $user = User::factory()->create(['password' => 'Secret123', 'is_active' => false]);

        $this->post('/admin/login', ['email' => $user->email, 'password' => 'Secret123'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_users_without_admin_role_are_forbidden(): void
    {
        $user = User::factory()->create(['role' => 'editor']);

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_password_reset_flow(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post('/admin/forgot-password', ['email' => $user->email])->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
            $this->get(route('admin.password.reset', ['token' => $notification->token, 'email' => $user->email]))->assertOk();

            $this->post('/admin/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'NewPass123',
                'password_confirmation' => 'NewPass123',
            ])->assertRedirect(route('admin.login'));

            return true;
        });

        $this->assertTrue(Hash::check('NewPass123', $user->fresh()->password));
    }

    public function test_unknown_email_gets_the_same_reset_response(): void
    {
        $this->post('/admin/forgot-password', ['email' => 'nobody@example.com'])->assertSessionHas('status');
    }

    public function test_admin_can_change_password(): void
    {
        $user = User::factory()->create(['password' => 'OldPass123']);

        $this->actingAs($user)->put('/admin/profile/password', [
            'current_password' => 'OldPass123',
            'password' => 'NewPass456',
            'password_confirmation' => 'NewPass456',
        ])->assertSessionHas('success');

        $this->assertTrue(Hash::check('NewPass456', $user->fresh()->password));
    }

    public function test_change_password_requires_current_password(): void
    {
        $user = User::factory()->create(['password' => 'OldPass123']);

        $this->actingAs($user)->put('/admin/profile/password', [
            'current_password' => 'wrong',
            'password' => 'NewPass456',
            'password_confirmation' => 'NewPass456',
        ])->assertSessionHasErrorsIn('password', 'current_password');
    }
}
