<?php

namespace App\Rules;

use App\Models\Team;
use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class TeamMemberRule implements ValidationRule
{
    protected $teamId;

    public function __construct($teamId)
    {
        $this->teamId = $teamId;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value || ! $this->teamId) {
            return;
        }

        $user = User::find($value);
        $team = Team::find($this->teamId);

        if (! $user || ! $team) {
            return;
        }

        if (! $team->users()->where('users.id', $user->id)->exists()) {
            $fail('選択されたユーザーは指定されたチームのメンバーではありません。');
        }
    }
}
