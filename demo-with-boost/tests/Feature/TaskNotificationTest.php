<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Models\UserNotificationSetting;
use App\Notifications\TaskAssignedNotification;
use App\Notifications\TaskDueTomorrowNotification;
use App\Notifications\TaskOverdueNotification;
use App\Notifications\TaskStatusChangedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class TaskNotificationTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_task_assigned_notification_is_sent_with_default_settings(): void
    {
        Notification::fake();

        $team = Team::factory()->create();
        $assignedBy = User::factory()->create();
        $assignedTo = User::factory()->create();

        $team->users()->attach([$assignedBy->id, $assignedTo->id]);

        $task = Task::factory()->create([
            'team_id' => $team->id,
            'assigned_to' => $assignedTo->id,
            'created_by' => $assignedBy->id,
        ]);

        $assignedTo->notify(new TaskAssignedNotification($task, $assignedBy));

        Notification::assertSentTo(
            $assignedTo,
            TaskAssignedNotification::class,
            function ($notification) use ($task, $assignedBy) {
                return $notification->task->id === $task->id &&
                       $notification->assignedBy->id === $assignedBy->id;
            }
        );
    }

    public function test_task_assigned_notification_respects_user_settings(): void
    {
        Notification::fake();

        $team = Team::factory()->create();
        $assignedBy = User::factory()->create();
        $assignedTo = User::factory()->create();

        $team->users()->attach([$assignedBy->id, $assignedTo->id]);

        UserNotificationSetting::factory()->create([
            'user_id' => $assignedTo->id,
            'task_assigned_email' => false,
            'task_assigned_database' => true,
        ]);

        $task = Task::factory()->create([
            'team_id' => $team->id,
            'assigned_to' => $assignedTo->id,
            'created_by' => $assignedBy->id,
        ]);

        $notification = new TaskAssignedNotification($task, $assignedBy);
        $channels = $notification->via($assignedTo);

        $this->assertEquals(['database'], $channels);
    }

    public function test_task_due_tomorrow_notification_is_sent(): void
    {
        Notification::fake();

        $team = Team::factory()->create();
        $assignedTo = User::factory()->create();

        $team->users()->attach($assignedTo->id);

        $task = Task::factory()->create([
            'team_id' => $team->id,
            'assigned_to' => $assignedTo->id,
            'due_date' => now()->addDay(),
        ]);

        $assignedTo->notify(new TaskDueTomorrowNotification($task));

        Notification::assertSentTo(
            $assignedTo,
            TaskDueTomorrowNotification::class,
            function ($notification) use ($task) {
                return $notification->task->id === $task->id;
            }
        );
    }

    public function test_task_overdue_notification_is_sent(): void
    {
        Notification::fake();

        $team = Team::factory()->create();
        $assignedTo = User::factory()->create();

        $team->users()->attach($assignedTo->id);

        $task = Task::factory()->create([
            'team_id' => $team->id,
            'assigned_to' => $assignedTo->id,
            'due_date' => now()->subDay(),
            'status' => 'pending',
        ]);

        $assignedTo->notify(new TaskOverdueNotification($task));

        Notification::assertSentTo(
            $assignedTo,
            TaskOverdueNotification::class,
            function ($notification) use ($task) {
                return $notification->task->id === $task->id;
            }
        );
    }

    public function test_task_status_changed_notification_is_sent(): void
    {
        Notification::fake();

        $team = Team::factory()->create();
        $assignedTo = User::factory()->create();
        $changedBy = User::factory()->create();

        $team->users()->attach([$assignedTo->id, $changedBy->id]);

        $task = Task::factory()->create([
            'team_id' => $team->id,
            'assigned_to' => $assignedTo->id,
            'status' => 'completed',
        ]);

        $assignedTo->notify(new TaskStatusChangedNotification($task, 'pending', $changedBy));

        Notification::assertSentTo(
            $assignedTo,
            TaskStatusChangedNotification::class,
            function ($notification) use ($task, $changedBy) {
                return $notification->task->id === $task->id &&
                       $notification->changedBy->id === $changedBy->id &&
                       $notification->oldStatus === 'pending';
            }
        );
    }

    public function test_notification_channels_respect_user_settings(): void
    {
        $team = Team::factory()->create();
        $user = User::factory()->create();

        $team->users()->attach($user->id);

        UserNotificationSetting::factory()->create([
            'user_id' => $user->id,
            'task_assigned_email' => true,
            'task_assigned_database' => false,
            'task_due_tomorrow_email' => false,
            'task_due_tomorrow_database' => true,
        ]);

        $task = Task::factory()->create([
            'team_id' => $team->id,
            'assigned_to' => $user->id,
        ]);

        $assignedNotification = new TaskAssignedNotification($task, $user);
        $dueTomorrowNotification = new TaskDueTomorrowNotification($task);

        $this->assertEquals(['mail'], $assignedNotification->via($user));
        $this->assertEquals(['database'], $dueTomorrowNotification->via($user));
    }

    public function test_notification_data_structure(): void
    {
        $team = Team::factory()->create();
        $assignedBy = User::factory()->create();
        $assignedTo = User::factory()->create();

        $team->users()->attach([$assignedBy->id, $assignedTo->id]);

        $task = Task::factory()->create([
            'team_id' => $team->id,
            'assigned_to' => $assignedTo->id,
            'title' => 'Test Task',
        ]);

        $notification = new TaskAssignedNotification($task, $assignedBy);
        $data = $notification->toArray($assignedTo);

        $this->assertArrayHasKey('task_id', $data);
        $this->assertArrayHasKey('task_title', $data);
        $this->assertArrayHasKey('assigned_by', $data);
        $this->assertArrayHasKey('message', $data);
        
        $this->assertEquals($task->id, $data['task_id']);
        $this->assertEquals('Test Task', $data['task_title']);
        $this->assertEquals($assignedBy->name, $data['assigned_by']);
    }
}
