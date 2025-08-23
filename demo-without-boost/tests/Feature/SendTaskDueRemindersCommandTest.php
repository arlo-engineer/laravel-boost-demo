<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Notifications\TaskDueTomorrowNotification;
use App\Notifications\TaskOverdueNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class SendTaskDueRemindersCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_sends_due_tomorrow_notifications(): void
    {
        $team = Team::factory()->create();
        $user = User::factory()->create();
        $creator = User::factory()->create();
        $user->teams()->attach($team);
        $creator->teams()->attach($team);

        Task::factory()->create([
            'team_id' => $team->id,
            'assigned_to' => $user->id,
            'created_by' => $creator->id,
            'due_date' => now()->addDay()->toDateString(),
            'status' => 'pending',
        ]);

        Task::factory()->create([
            'team_id' => $team->id,
            'assigned_to' => $user->id,
            'created_by' => $creator->id,
            'due_date' => now()->addDays(2)->toDateString(),
            'status' => 'pending',
        ]);
        
        Notification::fake();

        $this->artisan('tasks:send-due-reminders')
            ->assertExitCode(0);

        Notification::assertSentToTimes($user, TaskDueTomorrowNotification::class, 1);
        Notification::assertNotSentTo($user, TaskOverdueNotification::class);
    }

    public function test_command_sends_overdue_notifications(): void
    {
        $team = Team::factory()->create();
        $user = User::factory()->create();
        $creator = User::factory()->create();
        $user->teams()->attach($team);
        $creator->teams()->attach($team);

        Task::factory()->create([
            'team_id' => $team->id,
            'assigned_to' => $user->id,
            'created_by' => $creator->id,
            'due_date' => now()->subDay()->toDateString(),
            'status' => 'in_progress',
        ]);

        Task::factory()->create([
            'team_id' => $team->id,
            'assigned_to' => $user->id,
            'created_by' => $creator->id,
            'due_date' => now()->subDays(2)->toDateString(),
            'status' => 'review',
        ]);

        Task::factory()->create([
            'team_id' => $team->id,
            'assigned_to' => $user->id,
            'created_by' => $creator->id,
            'due_date' => now()->subDay()->toDateString(),
            'status' => 'completed',
        ]);
        
        Notification::fake();

        $this->artisan('tasks:send-due-reminders')
            ->assertExitCode(0);

        Notification::assertSentToTimes($user, TaskOverdueNotification::class, 2);
        Notification::assertNotSentTo($user, TaskDueTomorrowNotification::class);
    }

    public function test_command_does_not_send_notifications_for_completed_tasks(): void
    {
        $team = Team::factory()->create();
        $user = User::factory()->create();
        $creator = User::factory()->create();
        $user->teams()->attach($team);
        $creator->teams()->attach($team);

        Task::factory()->create([
            'team_id' => $team->id,
            'assigned_to' => $user->id,
            'created_by' => $creator->id,
            'due_date' => now()->addDay()->toDateString(),
            'status' => 'completed',
        ]);

        Task::factory()->create([
            'team_id' => $team->id,
            'assigned_to' => $user->id,
            'created_by' => $creator->id,
            'due_date' => now()->subDay()->toDateString(),
            'status' => 'completed',
        ]);
        
        Notification::fake();

        $this->artisan('tasks:send-due-reminders')
            ->assertExitCode(0);

        Notification::assertNothingSent();
    }

    public function test_command_does_not_send_notifications_for_unassigned_tasks(): void
    {
        $team = Team::factory()->create();
        $creator = User::factory()->create();
        $creator->teams()->attach($team);

        Task::factory()->create([
            'team_id' => $team->id,
            'assigned_to' => null,
            'created_by' => $creator->id,
            'due_date' => now()->addDay()->toDateString(),
            'status' => 'pending',
        ]);

        Task::factory()->create([
            'team_id' => $team->id,
            'assigned_to' => null,
            'created_by' => $creator->id,
            'due_date' => now()->subDay()->toDateString(),
            'status' => 'pending',
        ]);
        
        Notification::fake();

        $this->artisan('tasks:send-due-reminders')
            ->assertExitCode(0);

        Notification::assertNothingSent();
    }
}
