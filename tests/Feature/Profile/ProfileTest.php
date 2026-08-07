<?php

namespace Tests\Feature\Profile;

use App\Models\Users\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Fortify;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_profile(): void
    {
        $this->get(route('profile.edit'))->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_view_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee(__('Details'))
            ->assertSee(__('Security'));
    }

    public function test_user_can_update_profile_details(): void
    {
        $user = User::factory()->create();
        $user->demographics()->create();

        $payload = [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'birthdate' => '1990-05-15',
            'line1' => '123 Main St',
            'city' => 'Springfield',
            'state' => 'IL',
            'postal_code' => '62701',
            'country' => 'US',
            'country_code' => '+1',
            'number' => '5551234567',
            'type' => 'mobile',
        ];

        $response = $this->actingAs($user)->patch(route('profile.update'), $payload);

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHas('status', 'profile-details-updated');

        $user->refresh()->load('demographics.address', 'demographics.phone');

        $this->assertSame('Jane', $user->demographics->first_name);
        $this->assertSame('Doe', $user->demographics->last_name);
        $this->assertSame('1990-05-15', $user->demographics->birthdate->format('Y-m-d'));
        $this->assertSame('123 Main St', $user->demographics->address->line1);
        $this->assertSame('5551234567', $user->demographics->phone->number);
    }

    public function test_profile_details_update_validates_required_fields(): void
    {
        $user = User::factory()->create();
        $user->demographics()->create();

        $response = $this->actingAs($user)->patch(route('profile.update'), []);

        $response->assertSessionHasErrors([
            'first_name',
            'last_name',
            'birthdate',
            'line1',
            'city',
            'state',
            'postal_code',
            'country',
            'country_code',
            'number',
        ]);
    }

    public function test_user_can_update_password_from_security_tab(): void
    {
        $user = User::factory()->create([
            'password' => 'password',
        ]);

        $response = $this->actingAs($user)->put(route('user-password.update'), [
            'current_password' => 'password',
            'password' => 'new-secure-password',
            'password_confirmation' => 'new-secure-password',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status', Fortify::PASSWORD_UPDATED);
        $this->assertTrue(Hash::check('new-secure-password', $user->fresh()->password));
    }

    public function test_user_can_enable_and_confirm_two_factor_authentication(): void
    {
        $user = User::factory()->create([
            'password' => 'password',
        ]);

        $this->actingAs($user)->post(route('password.confirm.store'), [
            'password' => 'password',
        ])->assertRedirect();

        $this->actingAs($user)->post(route('two-factor.enable'))
            ->assertRedirect();

        $user->refresh();

        $this->assertNotNull($user->two_factor_secret);
        $this->assertNull($user->two_factor_confirmed_at);

        $secret = Fortify::currentEncrypter()->decrypt($user->two_factor_secret);
        $code = app(Google2FA::class)->getCurrentOtp($secret);

        $this->actingAs($user)->post(route('two-factor.confirm'), [
            'code' => $code,
        ])->assertRedirect();

        $user->refresh();

        $this->assertTrue($user->hasEnabledTwoFactorAuthentication());
    }
}
