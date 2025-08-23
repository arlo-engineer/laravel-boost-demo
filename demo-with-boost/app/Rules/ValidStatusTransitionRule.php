<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidStatusTransitionRule implements ValidationRule
{
    protected array $validTransitions = [
        'pending' => ['in_progress', 'completed'],
        'in_progress' => ['review', 'pending'],
        'review' => ['completed', 'in_progress'],
        'completed' => [],
    ];

    public function __construct(protected string $currentStatus)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === $this->currentStatus) {
            return;
        }

        $allowedStatuses = $this->validTransitions[$this->currentStatus] ?? [];
        
        if (!in_array($value, $allowedStatuses, true)) {
            $fail(match ($this->currentStatus) {
                'pending' => '待機中のタスクは進行中または完了のみ変更可能です。',
                'in_progress' => '進行中のタスクはレビュー中または待機中のみ変更可能です。',
                'review' => 'レビュー中のタスクは完了または進行中のみ変更可能です。',
                'completed' => '完了したタスクのステータスは変更できません。',
                default => '無効なステータス遷移です。',
            });
        }
    }
}
