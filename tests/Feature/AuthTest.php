<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\LoginNotification;
use App\Notifications\PasswordResetSuccessNotification;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;
use Mockery;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);
    }

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_customer_login_redirects_to_home(): void
    {
        $customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
        ]);

        $response = $this->post('/login', [
            'email' => $customer->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($customer);
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_login_page_displays_google_login_button(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee('Masuk dengan Google');
        $response->assertSee(route('auth.google.redirect'), false);
    }

    public function test_google_redirect_returns_error_when_not_configured(): void
    {
        config([
            'services.google.client_id' => null,
            'services.google.client_secret' => null,
        ]);

        $response = $this->get(route('auth.google.redirect'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
    }

    public function test_google_redirect_redirects_to_google_when_configured(): void
    {
        config([
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect' => 'http://localhost/auth/google/callback',
        ]);

        $response = $this->get(route('auth.google.redirect'));

        $response->assertRedirect();
        $this->assertStringContainsString('accounts.google.com', (string) $response->headers->get('Location'));
    }

    public function test_google_callback_creates_and_logs_in_new_customer(): void
    {
        $socialiteUser = Mockery::mock(SocialiteUser::class);
        $socialiteUser->shouldReceive('getId')->andReturn('google-123');
        $socialiteUser->shouldReceive('getName')->andReturn('Siti Rahma');
        $socialiteUser->shouldReceive('getEmail')->andReturn('siti@example.com');

        Socialite::shouldReceive('driver->user')->once()->andReturn($socialiteUser);

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'siti@example.com',
            'google_id' => 'google-123',
            'role' => User::ROLE_CUSTOMER,
            'password' => null,
        ]);
    }

    public function test_google_callback_links_existing_admin_by_email(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin-google@example.com',
            'role' => User::ROLE_ADMIN,
        ]);

        $socialiteUser = Mockery::mock(SocialiteUser::class);
        $socialiteUser->shouldReceive('getId')->andReturn('google-admin-1');
        $socialiteUser->shouldReceive('getName')->andReturn($admin->name);
        $socialiteUser->shouldReceive('getEmail')->andReturn('admin-google@example.com');

        Socialite::shouldReceive('driver->user')->once()->andReturn($socialiteUser);

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'google_id' => 'google-admin-1',
        ]);
    }

    public function test_duplicate_email_registration_is_rejected_case_insensitively(): void
    {
        User::factory()->create([
            'email' => 'budi@example.com',
        ]);

        $response = $this->post('/register', [
            'name' => 'Budi Kedua',
            'email' => 'Budi@Example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_login_sends_notification_to_user_email(): void
    {
        Notification::fake();

        $customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->post('/login', [
            'email' => $customer->email,
            'password' => 'password',
        ])->assertRedirect(route('home'));

        Notification::assertSentTo($customer, LoginNotification::class, function (LoginNotification $notification): bool {
            return $notification->method === 'Email & Password';
        });
    }

    public function test_google_login_sends_notification_to_user_email(): void
    {
        Notification::fake();

        $socialiteUser = Mockery::mock(SocialiteUser::class);
        $socialiteUser->shouldReceive('getId')->andReturn('google-notif-1');
        $socialiteUser->shouldReceive('getName')->andReturn('Dewi Lestari');
        $socialiteUser->shouldReceive('getEmail')->andReturn('dewi@example.com');

        Socialite::shouldReceive('driver->user')->once()->andReturn($socialiteUser);

        $this->get(route('auth.google.callback'))->assertRedirect(route('home'));

        $user = User::query()->where('email', 'dewi@example.com')->firstOrFail();

        Notification::assertSentTo($user, LoginNotification::class, function (LoginNotification $notification): bool {
            return $notification->method === 'Google';
        });
    }

    public function test_forgot_password_sends_reset_link_to_registered_email(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'pelanggan@example.com',
        ]);

        $this->post(route('password.email'), [
            'email' => 'Pelanggan@Example.com',
        ])->assertSessionHas('success');

        Notification::assertSentTo($user, ResetPasswordNotification::class);
    }

    public function test_forgot_password_rejects_unregistered_email(): void
    {
        Notification::fake();

        $this->post(route('password.email'), [
            'email' => 'tidak-ada@example.com',
        ])->assertSessionHasErrors('email');

        Notification::assertNothingSent();
    }

    public function test_reset_password_updates_password_and_sends_confirmation_email(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'reset@example.com',
        ]);

        $token = Password::broker()->createToken($user);

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => 'reset@example.com',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');
        $this->assertTrue(Hash::check('newpassword123', $user->fresh()->password));

        Notification::assertSentTo($user, PasswordResetSuccessNotification::class);
    }
}
