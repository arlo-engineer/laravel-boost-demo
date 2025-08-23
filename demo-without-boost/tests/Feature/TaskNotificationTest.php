<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Models\UserNotificationSettings;
use App\Notifications\TaskAssignedNotification;
use App\Notifications\TaskStatusChangedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class TaskNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_assigned_notification_sent_when_task_created_with_assigned_user(): void
    {
        Notification::fake();

        $team = Team::factory()->create();
        $creator = User::factory()->create();
        $assignee = User::factory()->create();
        
        $creator->teams()->attach($team);
        $assignee->teams()->attach($team);

        $this->actingAs($creator);

        $task = Task::factory()->create([
            'team_id' => $team->id,
            'assigned_to' => $assignee->id,
        ]);

        Notification::assertSentTo(
            $assignee,
            TaskAssignedNotification::class,
            function ($notification) use ($task) {
                return $notification->task->id === $task->id;
            }
        );
    }

    public function test_task_assigned_notification_sent_when_task_assigned_to_user(): void
    {
        Notification::fake();

        $team = Team::factory()->create();
        $creator = User::factory()->create();
        $assignee = User::factory()->create();
        
        $creator->teams()->attach($team);
        $assignee->teams()->attach($team);

        $this->actingAs($creator);

        $task = Task::factory()->create([
            'team_id' => $team->id,
            'assigned_to' => null,
        ]);

        $task->update(['assigned_to' => $assignee->id]);

        Notification::assertSentTo(
            $assignee,
            TaskAssignedNotification::class,
            function ($notification) use ($task) {
                return $notification->task->id === $task->id;
            }
        );
    }

    public function test_task_status_changed_notification_sent_when_status_updated(): void
    {
        Notification::fake();

        $team = Team::factory()->create();
        $creator = User::factory()->create();
        $assignee = User::factory()->create();
        
        $creator->teams()->attach($team);
        $assignee->teams()->attach($team);

        $this->actingAs($creator);

        $task = Task::factory()->create([
            'team_id' => $team->id,
            'assigned_to' => $assignee->id,
            'status' => 'pending',
        ]);

        Notification::clearResolvedInstances();

        $task->update(['status' => 'in_progress']);

        Notification::assertSentTo(
            $assignee,
            TaskStatusChangedNotification::class,
            function ($notification) use ($task) {
                return $notification->task->id === $task->id
                    && $notification->oldStatus === 'pending'
                    && $notification->newStatus === 'in_progress';
            }
        );
    }

    public function test_notification_respects_user_settings_for_email(): void
    {
        $team = Team::factory()->create();
        $creator = User::factory()->create();
        $assignee = User::factory()->create();
        
        $creator->teams()->attach($team);
        $assignee->teams()->attach($team);

        UserNotificationSettings::create([
            'user_id' => $assignee->id,
            'email_task_assigned' => false,
            'database_notifications' => true,
        ]);

        $this->actingAs($creator);

        $task = Task::factory()->create([
            'team_id' => $team->id,
            'assigned_to' => $assignee->id,
        ]);

        $notification = new TaskAssignedNotification($task);
        $channels = $notification->via($assignee);

        $this->assertContains('database', $channels);
        $this->assertNotContains('mail', $channels);
    }

    public function test_notification_settings_can_be_updated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = $this->patch(route('notifications.settings.update'), [
            'email_task_assigned' => true,
            'email_task_due_reminder' => false,
            'email_task_overdue' => true,
            'email_task_status_changed' => false,
            'database_notifications' => true,
        ]);

        $response->assertRedirect(route('notifications.settings'))
            ->assertSessionHas('status', '通知設定を更新しました。');

        $settings = UserNotificationSettings::where('user_id', $user->id)->first();

        $this->assertTrue($settings->email_task_assigned);
        $this->assertFalse($settings->email_task_due_reminder);
        $this->assertTrue($settings->email_task_overdue);
        $this->assertFalse($settings->email_task_status_changed);
        $this->assertTrue($settings->database_notifications);
    }

    public function test_notifications_can_be_marked_as_read(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $user->notifications()->create([
            'id' => '12345678-1234-1234-1234-123456789012',
            'type' => 'App\\Notifications\\TaskAssignedNotification',
            'data' => ['task_id' => 1, 'task_title' => 'Test Task'],
            'read_at' => null,
        ]);

        $response = $this->post(route('notifications.read', '12345678-1234-1234-1234-123456789012'));

        $response->assertJson(['success' => true]);

        $notification = $user->notifications()->first();
        $this->assertNotNull($notification->read_at);
    }

    public function test_all_notifications_can_be_marked_as_read(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $user->notifications()->createMany([
            [
                'id' => '12345678-1234-1234-1234-123456789012',
                'type' => 'App\\Notifications\\TaskAssignedNotification',
                'data' => ['task_id' => 1, 'task_title' => 'Test Task 1'],
                'read_at' => null,
            ],
            [
                'id' => '12345678-1234-1234-1234-123456789013',
                'type' => 'App\\Notifications\\TaskAssignedNotification',
                'data' => ['task_id' => 2, 'task_title' => 'Test Task 2'],
                'read_at' => null,
            ],
        ]);

        $response = $this->post(route('notifications.read-all'));

        $response->assertJson(['success' => true]);

        $unreadCount = $user->unreadNotifications()->count();
        $this->assertEquals(0, $unreadCount);
    }
}
