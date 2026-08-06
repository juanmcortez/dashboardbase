<?php

namespace Tests\Feature\Auth;

use App\Models\Demographics\Demographics;
use App\Models\Users\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Fortify\Fortify;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_authenticate_using_username(): void
    {
        $user = User::factory()->create([
            'username' => 'johndoe',
            'password' => 'password',
        ]);

        $response = $this->post('/login', [
            'email' => 'johndoe',
            'password' => 'password',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    public function test_users_can_authenticate_using_email(): void
    {
        $user = User::factory()->create([
            'email' => 'john@example.com',
            'password' => 'password',
        ]);

        $response = $this->post('/login', [
            'email' => 'john@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    public function test_users_cannot_authenticate_with_invalid_credentials(): void
    {
        User::factory()->create([
            'username' => 'johndoe',
            'password' => 'password',
        ]);

        $response = $this->post('/login', [
            'email' => 'johndoe',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors();
        $this->assertGuest();
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'username' => 'newuser',
            'email' => 'newuser@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated();

        $user = User::query()->where('username', 'newuser')->first();

        $this->assertNotNull($user);
        $this->assertDatabaseHas('users', [
            'username' => 'newuser',
            'email' => 'newuser@example.com',
        ]);

        $demographics = Demographics::query()
            ->where('demographicable_id', $user->id)
            ->where('demographicable_type', User::class)
            ->first();

        $this->assertNotNull($demographics);
        $this->assertNull($demographics->first_name);
        $this->assertNull($demographics->last_name);
        $this->assertNull($demographics->birthdate);
    }

    public function test_registration_requires_unique_username_and_email(): void
    {
        User::factory()->create([
            'username' => 'taken',
            'email' => 'taken@example.com',
        ]);

        $response = $this->post('/register', [
            'username' => 'taken',
            'email' => 'taken@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors(['username', 'email']);
        $this->assertGuest();
    }

    public function test_users_with_two_factor_enabled_are_challenged(): void
    {
        $user = User::factory()->create([
            'email' => 'two-factor@example.com',
            'password' => 'password',
        ]);

        $provider = app(TwoFactorAuthenticationProvider::class);
        (new EnableTwoFactorAuthentication($provider))($user);

        $user->forceFill([
            'two_factor_confirmed_at' => now(),
        ])->save();

        $response = $this->post('/login', [
            'email' => 'two-factor@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('two-factor.login'));
        $this->assertGuest();
    }

    public function test_users_can_complete_two_factor_challenge(): void
    {
        $user = User::factory()->create([
            'email' => 'two-factor@example.com',
            'password' => 'password',
        ]);

        $provider = app(TwoFactorAuthenticationProvider::class);
        (new EnableTwoFactorAuthentication($provider))($user);

        $user->forceFill([
            'two_factor_confirmed_at' => now(),
        ])->save();

        $this->post('/login', [
            'email' => 'two-factor@example.com',
            'password' => 'password',
        ]);

        $secret = Fortify::currentEncrypter()->decrypt($user->fresh()->two_factor_secret);
        $code = app(Google2FA::class)->getCurrentOtp($secret);

        $response = $this->post('/two-factor-challenge', [
            'code' => $code,
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }
}
