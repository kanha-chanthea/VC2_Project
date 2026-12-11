<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\NotificationPreference;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationApiTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        \Spatie\Permission\Models\Permission::firstOrCreate([
            'name' => 'view-notifications',
            'guard_name' => 'web',
        ]);

        $this->user->givePermissionTo('view-notifications');

        $this->token = $this->user->createToken('test-token')->plainTextToken;
    }

    /** @test */
    public function it_can_list_notifications(): void
    {
        Notification::createForUser($this->user->id, 'agreement_expiry', 'Test Title', 'Test Message');

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/notifications');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    '*' => ['id', 'user_id', 'type', 'title', 'message', 'is_read', 'created_at'],
                ],
                'pagination',
            ]);
    }

    /** @test */
    public function it_can_filter_notifications_by_type(): void
    {
        Notification::createForUser($this->user->id, 'agreement_expiry', 'Expiry', 'Expiry message');
        Notification::createForUser($this->user->id, 'follow_up', 'Follow Up', 'Follow up message');

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/notifications?type=agreement_expiry');

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals('agreement_expiry', $response->json('data.0.type'));
    }

    /** @test */
    public function it_can_filter_notifications_by_read_status(): void
    {
        Notification::createForUser($this->user->id, 'agreement_expiry', 'Unread', 'Unread');
        $read = Notification::createForUser($this->user->id, 'follow_up', 'Read', 'Read');
        $read->markAsRead();

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/notifications?is_read=true');

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
        $this->assertTrue($response->json('data.0.is_read'));
    }

    /** @test */
    public function it_returns_unread_count(): void
    {
        Notification::createForUser($this->user->id, 'agreement_expiry', 'Title', 'Message');
        Notification::createForUser($this->user->id, 'follow_up', 'Title', 'Message');
        $read = Notification::createForUser($this->user->id, 'grant_deadline', 'Read', 'Read');
        $read->markAsRead();

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/notifications/unread-count');

        $response->assertStatus(200)
            ->assertJsonPath('data.count', 2);
    }

    /** @test */
    public function it_can_mark_a_notification_as_read(): void
    {
        $notification = Notification::createForUser($this->user->id, 'agreement_expiry', 'Title', 'Message');

        $this->assertFalse($notification->fresh()->is_read);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson("/api/notifications/{$notification->id}/read");

        $response->assertStatus(200);
        $this->assertTrue($notification->fresh()->is_read);
        $this->assertNotNull($notification->fresh()->read_at);
    }

    /** @test */
    public function it_cannot_mark_another_users_notification_as_read(): void
    {
        $otherUser = User::factory()->create();
        $notification = Notification::createForUser($otherUser->id, 'agreement_expiry', 'Title', 'Message');

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson("/api/notifications/{$notification->id}/read");

        $response->assertStatus(403);
        $this->assertFalse($notification->fresh()->is_read);
    }

    /** @test */
    public function it_can_mark_all_notifications_as_read(): void
    {
        Notification::createForUser($this->user->id, 'agreement_expiry', 'Title', 'Message');
        Notification::createForUser($this->user->id, 'follow_up', 'Title', 'Message');
        Notification::createForUser($this->user->id, 'grant_deadline', 'Title', 'Message');

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/notifications/read-all');

        $response->assertStatus(200);
        $this->assertEquals(
            0,
            Notification::forUser($this->user->id)->unread()->count()
        );
    }

    /** @test */
    public function it_can_delete_a_notification(): void
    {
        $notification = Notification::createForUser($this->user->id, 'agreement_expiry', 'Title', 'Message');

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->deleteJson("/api/notifications/{$notification->id}");

        $response->assertStatus(200);
        $this->assertNull(Notification::find($notification->id));
    }

    /** @test */
    public function it_cannot_delete_another_users_notification(): void
    {
        $otherUser = User::factory()->create();
        $notification = Notification::createForUser($otherUser->id, 'agreement_expiry', 'Title', 'Message');

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->deleteJson("/api/notifications/{$notification->id}");

        $response->assertStatus(403);
        $this->assertNotNull(Notification::find($notification->id));
    }

    /** @test */
    public function it_requires_authentication(): void
    {
        $response = $this->getJson('/api/notifications');
        $response->assertStatus(401);
    }

    // ─── Notification Preference Tests ────────────────────────────────────

    /** @test */
    public function it_can_get_notification_preferences(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/notification-preferences');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => ['type', 'enabled'],
                ],
            ]);
    }

    /** @test */
    public function it_can_toggle_a_notification_preference(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/notification-preferences/follow_up/toggle');

        $response->assertStatus(200)
            ->assertJsonPath('data.type', 'follow_up')
            ->assertJsonPath('data.enabled', false);

        // Toggle again to re-enable
        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/notification-preferences/follow_up/toggle');

        $response->assertStatus(200)
            ->assertJsonPath('data.enabled', true);
    }

    /** @test */
    public function it_validates_invalid_notification_type_for_toggle(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/notification-preferences/invalid_type/toggle');

        $response->assertStatus(400);
    }

    /** @test */
    public function it_can_update_all_preferences_at_once(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->putJson('/api/notification-preferences', [
                'preferences' => [
                    ['type' => 'agreement_expiry', 'enabled' => false],
                    ['type' => 'follow_up', 'enabled' => true],
                    ['type' => 'grant_deadline', 'enabled' => false],
                    ['type' => 'reporting_deadline', 'enabled' => true],
                    ['type' => 'scheduled_meeting', 'enabled' => false],
                ],
            ]);

        $response->assertStatus(200);

        $this->assertFalse(
            NotificationPreference::where('user_id', $this->user->id)
                ->where('type', 'agreement_expiry')
                ->first()->enabled
        );

        $this->assertTrue(
            NotificationPreference::where('user_id', $this->user->id)
                ->where('type', 'follow_up')
                ->first()->enabled
        );
    }

    /** @test */
    public function it_prevents_sending_when_preference_is_disabled(): void
    {
        NotificationPreference::create([
            'user_id' => $this->user->id,
            'type' => 'follow_up',
            'enabled' => false,
        ]);

        $disabledIds = NotificationPreference::disabledUserIds('follow_up');
        $this->assertContains($this->user->id, $disabledIds);

        $this->assertFalse(NotificationPreference::isEnabledForUser($this->user->id, 'follow_up'));

        $this->assertTrue(NotificationPreference::isEnabledForUser($this->user->id, 'agreement_expiry'));
    }
}
