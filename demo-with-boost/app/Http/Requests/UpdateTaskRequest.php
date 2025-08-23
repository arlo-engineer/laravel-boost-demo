<?php

namespace App\Http\Requests;

use App\Rules\TeamMemberRule;
use App\Rules\ValidStatusTransitionRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends StoreTaskRequest
{
    public function authorize(): bool
    {
        $task = $this->route('task');
        
        if (!$task || $task->status === 'completed') {
            return false;
        }

        return parent::authorize();
    }

    public function rules(): array
    {
        $task = $this->route('task');
        $rules = parent::rules();

        $rules['status'] = [
            'required',
            Rule::in(['pending', 'in_progress', 'review', 'completed']),
            new ValidStatusTransitionRule($task->status ?? 'pending')
        ];

        foreach ($rules as $field => $fieldRules) {
            if ($field !== 'team_id') {
                if (is_array($fieldRules)) {
                    $rules[$field] = array_map(function ($rule) {
                        return is_string($rule) ? str_replace('required', 'sometimes', $rule) : $rule;
                    }, $fieldRules);
                }
            }
        }

        return $rules;
    }

    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'status.valid_status_transition' => 'このステータスに変更することはできません。',
        ]);
    }
}
