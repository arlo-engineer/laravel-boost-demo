<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_belongs_to_team(): void
    {
        $team = Team::factory()->create();
        $user = User::factory()->create();
        $team->users()->attach($user);

        $this->actingAs($user);

        $task = Task::factory()->create([
            'team_id' => $team->id,
            'created_by' => $user->id,
        ]);

        $this->assertInstanceOf(Team::class, $task->team);
        $this->assertEquals($team->id, $task->team->id);
    }

    public function test_user_can_only_see_tasks_from_their_teams(): void
    {
        $team1 = Team::factory()->create();
        $team2 = Team::factory()->create();
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $team1->users()->attach($user1);
        $team2->users()->attach($user2);

        $task1 = Task::factory()->create([
            'team_id' => $team1->id,
            'created_by' => $user1->id,
        ]);

        $task2 = Task::factory()->create([
            'team_id' => $team2->id,
            'created_by' => $user2->id,
        ]);

        $this->actingAs($user1);
        $tasks = Task::all();
        $this->assertCount(1, $tasks);
        $this->assertEquals($task1->id, $tasks->first()->id);

        $this->actingAs($user2);
        $tasks = Task::all();
        $this->assertCount(1, $tasks);
        $this->assertEquals($task2->id, $tasks->first()->id);
    }

    public function test_overdue_scope_works_correctly(): void
    {
        $team = Team::factory()->create();
        $user = User::factory()->create();
        $team->users()->attach($user);

        $this->actingAs($user);

        $overdueTask = Task::factory()->create([
            'team_id' => $team->id,
            'created_by' => $user->id,
            'due_date' => now()->subDay(),
            'status' => 'pending',
        ]);

        $futureTask = Task::factory()->create([
            'team_id' => $team->id,
            'created_by' => $user->id,
            'due_date' => now()->addDay(),
            'status' => 'pending',
        ]);

        $completedOverdueTask = Task::factory()->create([
            'team_id' => $team->id,
            'created_by' => $user->id,
            'due_date' => now()->subDay(),
            'status' => 'completed',
        ]);

        $overdueTasks = Task::overdue()->get();

        $this->assertCount(1, $overdueTasks);
        $this->assertEquals($overdueTask->id, $overdueTasks->first()->id);
    }

    public function test_cascade_delete_works_when_team_is_deleted(): void
    {
        $team = Team::factory()->create();
        $user = User::factory()->create();
        $team->users()->attach($user);

        $this->actingAs($user);

        $task = Task::factory()->create([
            'team_id' => $team->id,
            'created_by' => $user->id,
        ]);

        $this->assertDatabaseHas('tasks', ['id' => $task->id]);

        $team->delete();

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_created_by_is_automatically_set(): void
    {
        $team = Team::factory()->create();
        $user = User::factory()->create();
        $team->users()->attach($user);

        $this->actingAs($user);

        $task = Task::create([
            'title' => 'Test Task',
            'team_id' => $team->id,
        ]);

        $this->assertEquals($user->id, $task->created_by);
    }

    public function test_assigned_to_can_be_null(): void
    {
        $team = Team::factory()->create();
        $user = User::factory()->create();
        $team->users()->attach($user);

        $this->actingAs($user);

        $task = Task::factory()->create([
            'team_id' => $team->id,
            'created_by' => $user->id,
            'assigned_to' => null,
        ]);

        $this->assertNull($task->assigned_to);
        $this->assertNull($task->assignedTo);
    }

    public function test_status_and_priority_labels(): void
    {
        $team = Team::factory()->create();
        $user = User::factory()->create();
        $team->users()->attach($user);

        $this->actingAs($user);

        $task = Task::factory()->create([
            'team_id' => $team->id,
            'created_by' => $user->id,
            'status' => 'in_progress',
            'priority' => 'urgent',
        ]);

        $this->assertEquals('進行中', $task->status_label);
        $this->assertEquals('緊急', $task->priority_label);
    }
}
