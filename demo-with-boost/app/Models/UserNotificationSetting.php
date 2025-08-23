<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserNotificationSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'task_assigned_email',
        'task_assigned_database',
        'task_due_tomorrow_email',
        'task_due_tomorrow_database',
        'task_overdue_email',
        'task_overdue_database',
        'task_status_changed_email',
        'task_status_changed_database',
    ];

    protected function casts(): array
    {
        return [
            'task_assigned_email' => 'boolean',
            'task_assigned_database' => 'boolean',
            'task_due_tomorrow_email' => 'boolean',
            'task_due_tomorrow_database' => 'boolean',
            'task_overdue_email' => 'boolean',
            'task_overdue_database' => 'boolean',
            'task_status_changed_email' => 'boolean',
            'task_status_changed_database' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
