<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskValidationTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Team $team;
    protected User $teamMember;
    protected User $outsideUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->team = Team::factory()->create();
        $this->teamMember = User::factory()->create();
        $this->outsideUser = User::factory()->create();

        $this->user->teams()->attach($this->team);
        $this->teamMember->teams()->attach($this->team);
    }

    public function test_store_task_validation_passes_with_valid_data(): void
    {
        $validData = [
            'title' => 'Test Task',
            'description' => 'Test Description',
            'status' => 'pending',
            'priority' => 'medium',
            'due_date' => now()->addDays(1)->format('Y-m-d'),
            'team_id' => $this->team->id,
            'assigned_to' => $this->teamMember->id,
        ];

        $response = $this->actingAs($this->user)
            ->post(route('tasks.store'), $validData);

        $response->assertRedirect();
        $this->assertDatabaseHas('tasks', [
            'title' => 'Test Task',
            'created_by' => $this->user->id,
        ]);
    }

    public function test_title_is_required(): void
    {
        $data = [
            'description' => 'Test Description',
            'status' => 'pending',
            'priority' => 'medium',
            'due_date' => now()->addDays(1)->format('Y-m-d'),
            'team_id' => $this->team->id,
        ];

        $response = $this->actingAs($this->user)
            ->post(route('tasks.store'), $data);

        $response->assertSessionHasErrors('title');
    }

    public function test_title_cannot_exceed_255_characters(): void
    {
        $data = [
            'title' => str_repeat('a', 256),
            'status' => 'pending',
            'priority' => 'medium',
            'due_date' => now()->addDays(1)->format('Y-m-d'),
            'team_id' => $this->team->id,
        ];

        $response = $this->actingAs($this->user)
            ->post(route('tasks.store'), $data);

        $response->assertSessionHasErrors('title');
    }

    public function test_due_date_must_be_today_or_future(): void
    {
        $data = [
            'title' => 'Test Task',
            'status' => 'pending',
            'priority' => 'medium',
            'due_date' => now()->subDay()->format('Y-m-d'),
            'team_id' => $this->team->id,
        ];

        $response = $this->actingAs($this->user)
            ->post(route('tasks.store'), $data);

        $response->assertSessionHasErrors('due_date');
    }

    public function test_assigned_to_must_be_team_member(): void
    {
        $data = [
            'title' => 'Test Task',
            'status' => 'pending',
            'priority' => 'medium',
            'due_date' => now()->addDays(1)->format('Y-m-d'),
            'team_id' => $this->team->id,
            'assigned_to' => $this->outsideUser->id,
        ];

        $response = $this->actingAs($this->user)
            ->post(route('tasks.store'), $data);

        $response->assertSessionHasErrors('assigned_to');
    }

    public function test_status_transition_validation(): void
    {
        $task = Task::factory()->create([
            'status' => 'pending',
            'team_id' => $this->team->id,
            'created_by' => $this->user->id,
        ]);

        $validTransition = $this->actingAs($this->user)
            ->patch(route('tasks.update', $task), [
                'status' => 'in_progress',
                'team_id' => $this->team->id
            ]);
        $validTransition->assertRedirect();

        $task->refresh();
        $invalidTransition = $this->actingAs($this->user)
            ->patch(route('tasks.update', $task), [
                'status' => 'completed',
                'team_id' => $this->team->id
            ]);
        $invalidTransition->assertSessionHasErrors('status');
    }

    public function test_completed_task_cannot_be_updated(): void
    {
        $task = Task::factory()->create([
            'status' => 'completed',
            'team_id' => $this->team->id,
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)
            ->patch(route('tasks.update', $task), ['title' => 'Updated Title']);

        $response->assertForbidden();
    }
}
