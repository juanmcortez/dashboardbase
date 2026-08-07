<?php

namespace Tests\Feature\Notifications;

use App\Models\Users\User;
use App\Notifications\TestNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_mark_notifications_as_read(): void
    {
        $this->patch(route('notifications.read-all'))->assertRedirect(route('login'));
    }

    public function test_user_can_receive_database_notification(): void
    {
        $user = User::factory()->create();

        $user->notify(new TestNotification('Welcome aboard'));

        $this->assertDatabaseCount('notifications', 1);
        $this->assertSame(1, $user->unreadNotifications()->count());

        $notification = $user->notifications()->first();
        $this->assertSame('Welcome aboard', $notification->data['message']);
        $this->assertNull($notification->read_at);
    }

    public function test_user_can_mark_all_notifications_as_read(): void
    {
        $user = User::factory()->create();

        $user->notify(new TestNotification('First'));
        $user->notify(new TestNotification('Second'));

        $this->assertSame(2, $user->unreadNotifications()->count());

        $response = $this->actingAs($user)->patchJson(route('notifications.read-all'));

        $response->assertOk();
        $response->assertJson(['unread_count' => 0]);
        $this->assertSame(0, $user->fresh()->unreadNotifications()->count());
        $this->assertSame(2, $user->fresh()->readNotifications()->count());
    }

    public function test_profile_page_includes_notification_bell(): void
    {
        $user = User::factory()->create();
        $user->notify(new TestNotification('You have a new message'));

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee(__('Notifications'))
            ->assertSee('You have a new message');
    }
}
