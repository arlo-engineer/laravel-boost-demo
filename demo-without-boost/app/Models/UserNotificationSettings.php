<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserNotificationSettings extends Model
{
    protected $fillable = [
        'user_id',
        'email_task_assigned',
        'email_task_due_reminder',
        'email_task_overdue',
        'email_task_status_changed',
        'database_notifications',
    ];

    protected $casts = [
        'email_task_assigned' => 'boolean',
        'email_task_due_reminder' => 'boolean',
        'email_task_overdue' => 'boolean',
        'email_task_status_changed' => 'boolean',
        'database_notifications' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
