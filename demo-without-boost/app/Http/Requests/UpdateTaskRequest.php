<?php

namespace App\Http\Requests;

use App\Rules\TeamMemberRule;
use App\Rules\ValidStatusTransitionRule;
use Illuminate\Support\Facades\Auth;

class UpdateTaskRequest extends StoreTaskRequest
{
    public function authorize(): bool
    {
        if (! Auth::check()) {
            return false;
        }

        $task = $this->route('task');

        if ($task && $task->status === 'completed') {
            return false;
        }

        return true;
    }

    public function rules(): array
    {
        $task = $this->route('task');

        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => [
                'required',
                'in:pending,in_progress,review,completed',
                new ValidStatusTransitionRule($task ? $task->status : null),
            ],
            'priority' => ['required', 'in:low,medium,high,urgent'],
            'due_date' => ['nullable', 'date', 'after_or_equal:today'],
            'team_id' => ['required', 'exists:teams,id'],
            'assigned_to' => ['nullable', 'exists:users,id', new TeamMemberRule($this->input('team_id'))],
        ];
    }

    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'authorized' => '完了したタスクは編集できません。',
        ]);
    }
}
