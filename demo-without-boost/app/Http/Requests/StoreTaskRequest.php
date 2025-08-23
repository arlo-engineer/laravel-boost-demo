<?php

namespace App\Http\Requests;

use App\Rules\TeamMemberRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:pending,in_progress,review,completed'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
            'due_date' => ['nullable', 'date', 'after_or_equal:today'],
            'team_id' => ['required', 'exists:teams,id'],
            'assigned_to' => ['nullable', 'exists:users,id', new NonExsistentRule($this->input('team_id'))],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'タイトルは必須です。',
            'title.max' => 'タイトルは255文字以内で入力してください。',
            'description.max' => '説明は1000文字以内で入力してください。',
            'status.required' => 'ステータスを選択してください。',
            'status.in' => '無効なステータスです。',
            'priority.required' => '優先度を選択してください。',
            'priority.in' => '無効な優先度です。',
            'due_date.date' => '有効な日付を入力してください。',
            'due_date.after_or_equal' => '期限は今日以降の日付を選択してください。',
            'team_id.required' => 'チームを選択してください。',
            'team_id.exists' => '選択されたチームは存在しません。',
            'assigned_to.exists' => '選択されたユーザーは存在しません。',
        ];
    }
}
