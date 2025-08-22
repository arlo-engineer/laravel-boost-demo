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
        $task = Task::factory()->create(['team_id' => $team->id]);

        $this->assertEquals($team->id, $task->team->id);
    }

    public function test_user_can_only_see_tasks_from_their_teams(): void
    {
        $user = User::factory()->create();
        $userTeam = Team::factory()->create();
        $otherTeam = Team::factory()->create();
        
        $user->teams()->attach($userTeam);

        $userTask = Task::factory()->create(['team_id' => $userTeam->id]);
        $otherTask = Task::factory()->create(['team_id' => $otherTeam->id]);

        $this->actingAs($user);

        $tasks = Task::all();
        
        $this->assertTrue($tasks->contains($userTask));
        $this->assertFalse($tasks->contains($otherTask));
    }

    public function test_overdue_scope_returns_overdue_tasks(): void
    {
        $overdueTask = Task::factory()->overdue()->create();
        $futureTask = Task::factory()->create(['due_date' => now()->addDays(5)]);
        $completedOverdueTask = Task::factory()->create([
            'due_date' => now()->subDays(5),
            'status' => 'completed',
        ]);

        $overdueTasks = Task::overdue()->get();

        $this->assertTrue($overdueTasks->contains($overdueTask));
        $this->assertFalse($overdueTasks->contains($futureTask));
        $this->assertFalse($overdueTasks->contains($completedOverdueTask));
    }

    public function test_task_relationships(): void
    {
        $creator = User::factory()->create();
        $assignee = User::factory()->create();
        $team = Team::factory()->create();

        $task = Task::factory()->create([
            'team_id' => $team->id,
            'assigned_to' => $assignee->id,
            'created_by' => $creator->id,
        ]);

        $this->assertEquals($team->id, $task->team->id);
        $this->assertEquals($assignee->id, $task->assignedTo->id);
        $this->assertEquals($creator->id, $task->createdBy->id);
    }

    public function test_team_cascade_delete_removes_tasks(): void
    {
        $team = Team::factory()->create();
        $task = Task::factory()->create(['team_id' => $team->id]);

        $this->assertDatabaseHas('tasks', ['id' => $task->id]);

        $team->delete();

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_user_cascade_delete_removes_assigned_tasks(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['assigned_to' => $user->id]);

        $this->assertDatabaseHas('tasks', ['id' => $task->id]);

        $user->delete();

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_user_cascade_delete_removes_created_tasks(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['created_by' => $user->id]);

        $this->assertDatabaseHas('tasks', ['id' => $task->id]);

        $user->delete();

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_task_status_and_priority_accessors(): void
    {
        $task = Task::factory()->create([
            'status' => 'in_progress',
            'priority' => 'urgent',
        ]);

        $this->assertEquals('In Progress', $task->status_label);
        $this->assertEquals('Urgent', $task->priority_label);
    }

    public function test_task_without_due_date_is_not_overdue(): void
    {
        $task = Task::factory()->create(['due_date' => null]);

        $overdueTasks = Task::overdue()->get();

        $this->assertFalse($overdueTasks->contains($task));
    }
}
