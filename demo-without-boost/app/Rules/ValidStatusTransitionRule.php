<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidStatusTransitionRule implements ValidationRule
{
    protected $currentStatus;

    protected $validTransitions = [
        'pending' => ['in_progress', 'review'],
        'in_progress' => ['review', 'pending'],
        'review' => ['completed', 'in_progress'],
        'completed' => [],
    ];

    public function __construct($currentStatus)
    {
        $this->currentStatus = $currentStatus;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $this->currentStatus) {
            return;
        }

        if ($this->currentStatus === $value) {
            return;
        }

        if (! isset($this->validTransitions[$this->currentStatus])) {
            $fail('無効な現在のステータスです。');

            return;
        }

        if (! in_array($value, $this->validTransitions[$this->currentStatus])) {
            $statusLabels = [
                'pending' => '保留中',
                'in_progress' => '進行中',
                'review' => 'レビュー中',
                'completed' => '完了',
            ];

            $currentLabel = $statusLabels[$this->currentStatus] ?? $this->currentStatus;
            $targetLabel = $statusLabels[$value] ?? $value;

            $fail("「{$currentLabel}」から「{$targetLabel}」への変更はできません。");
        }
    }
}
