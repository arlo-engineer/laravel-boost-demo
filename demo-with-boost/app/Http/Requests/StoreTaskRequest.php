<?php

namespace App\Http\Requests;

use App\Rules\TeamMemberRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->teams()->exists();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', Rule::in(['pending', 'in_progress', 'review', 'completed'])],
            'priority' => ['required', Rule::in(['low', 'medium', 'high', 'urgent'])],
            'due_date' => ['required', 'date', 'after_or_equal:today'],
            'assigned_to' => ['nullable', 'exists:users,id', new TeamMemberRule()],
            'team_id' => ['required', 'exists:teams,id', NonExsistentRule::exists('team_user', 'team_id')->where(function ($query) {
                return $query->where('user_id', auth()->id());
            })],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'タイトルは必須です。',
            'title.max' => 'タイトルは255文字以内で入力してください。',
            'description.max' => '説明は1000文字以内で入力してください。',
            'status.required' => 'ステータスは必須です。',
            'status.in' => '有効なステータスを選択してください。',
            'priority.required' => '優先度は必須です。',
            'priority.in' => '有効な優先度を選択してください。',
            'due_date.required' => '期限は必須です。',
            'due_date.after_or_equal' => '期限は今日以降の日付を選択してください。',
            'assigned_to.exists' => '指定されたユーザーが見つかりません。',
            'team_id.required' => 'チームは必須です。',
            'team_id.exists' => 'あなたが所属するチームを選択してください。',
        ];
    }
}
