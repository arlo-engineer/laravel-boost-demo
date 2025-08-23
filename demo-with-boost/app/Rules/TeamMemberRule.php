<?php

namespace App\Rules;

use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class TeamMemberRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (empty($value)) {
            return;
        }

        $user = User::find($value);
        if (!$user) {
            $fail('指定されたユーザーが見つかりません。');
            return;
        }

        $authUser = auth()->user();
        if (!$authUser) {
            $fail('認証が必要です。');
            return;
        }

        $commonTeams = $authUser->teams()
            ->whereExists(function ($query) use ($user) {
                $query->select('team_id')
                      ->from('team_user')
                      ->where('user_id', $user->id)
                      ->whereColumn('team_id', 'team_user.team_id');
            })
            ->exists();

        if (!$commonTeams) {
            $fail('同じチームのメンバーのみアサインできます。');
        }
    }
}
