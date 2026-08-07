<?php

namespace Tests\Feature\Settings;

use App\Models\Settings\AppSetting;
use App\Models\Settings\UserSetting;
use App\Models\Users\User;
use App\Services\Settings\SettingsResolver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsResolverTest extends TestCase
{
    use RefreshDatabase;

    private SettingsResolver $resolver;

    protected function setUp(): void
    {
        parent::setUp();

        $this->resolver = app(SettingsResolver::class);
    }

    public function test_returns_app_setting_value_when_no_user_override_exists(): void
    {
        AppSetting::factory()->create([
            'key' => 'theme',
            'value' => 'dark',
            'type' => 'string',
        ]);

        $this->assertSame('dark', $this->resolver->get('theme'));
    }

    public function test_user_override_takes_precedence_when_setting_is_overridable(): void
    {
        $user = User::factory()->create();

        AppSetting::factory()->create([
            'key' => 'theme',
            'value' => 'dark',
            'type' => 'string',
            'is_overridable' => true,
        ]);

        UserSetting::factory()->forUser($user)->create([
            'key' => 'theme',
            'value' => 'light',
        ]);

        $this->assertSame('light', $this->resolver->get('theme', $user->id));
        $this->assertSame('dark', $this->resolver->get('theme'));
    }

    public function test_user_override_is_ignored_when_setting_is_not_overridable(): void
    {
        $user = User::factory()->create();

        AppSetting::factory()->notOverridable()->create([
            'key' => 'theme',
            'value' => 'dark',
            'type' => 'string',
        ]);

        UserSetting::factory()->forUser($user)->create([
            'key' => 'theme',
            'value' => 'light',
        ]);

        $this->assertSame('dark', $this->resolver->get('theme', $user->id));
    }

    public function test_casts_values_by_type(): void
    {
        AppSetting::factory()->typed('bool', true)->create(['key' => 'feature_enabled']);
        AppSetting::factory()->typed('int', 42)->create(['key' => 'max_items']);
        AppSetting::factory()->typed('json', ['foo' => 'bar'])->create(['key' => 'config']);

        $this->assertTrue($this->resolver->get('feature_enabled'));
        $this->assertSame(42, $this->resolver->get('max_items'));
        $this->assertSame(['foo' => 'bar'], $this->resolver->get('config'));
    }

    public function test_returns_null_for_unknown_key(): void
    {
        $this->assertNull($this->resolver->get('missing'));
    }
}
