<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_can_be_created_with_team_and_user(): void
    {
        $user = User::factory()->create();
        $team = Team::factory()->create();
        $team->users()->attach($user);

        $task = Task::create([
            'title' => 'Test Task',
            'description' => 'This is a test task',
            'status' => 'pending',
            'priority' => 'high',
            'team_id' => $team->id,
            'assigned_to' => $user->id,
        ]);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Test Task',
            'team_id' => $team->id,
            'assigned_to' => $user->id,
        ]);
    }

    public function test_task_belongs_to_team(): void
    {
        $team = Team::factory()->create();
        $task = Task::factory()->create(['team_id' => $team->id]);

        $this->assertTrue($task->team->is($team));
    }

    public function test_task_can_be_assigned_to_user(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['assigned_to' => $user->id]);

        $this->assertTrue($task->assignedUser->is($user));
    }

    public function test_team_has_many_tasks(): void
    {
        $team = Team::factory()->create();
        $task1 = Task::factory()->create(['team_id' => $team->id]);
        $task2 = Task::factory()->create(['team_id' => $team->id]);

        $this->assertCount(2, $team->tasks);
        $this->assertTrue($team->tasks->contains($task1));
        $this->assertTrue($team->tasks->contains($task2));
    }

    public function test_user_has_many_assigned_tasks(): void
    {
        $user = User::factory()->create();
        $task1 = Task::factory()->create(['assigned_to' => $user->id]);
        $task2 = Task::factory()->create(['assigned_to' => $user->id]);

        $this->assertCount(2, $user->assignedTasks);
        $this->assertTrue($user->assignedTasks->contains($task1));
        $this->assertTrue($user->assignedTasks->contains($task2));
    }

    public function test_task_can_exist_without_assigned_user(): void
    {
        $team = Team::factory()->create();
        $task = Task::factory()->create([
            'team_id' => $team->id,
            'assigned_to' => null,
        ]);

        $this->assertNull($task->assigned_to);
        $this->assertNull($task->assignedUser);
    }
}
