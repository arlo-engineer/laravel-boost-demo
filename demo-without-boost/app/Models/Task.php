<?php

namespace App\Models;

use App\Notifications\TaskAssignedNotification;
use App\Notifications\TaskStatusChangedNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'due_date',
        'team_id',
        'assigned_to',
        'created_by',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    protected static function booted()
    {
        static::creating(function ($task) {
            if (Auth::check()) {
                $task->created_by = Auth::id();
            }
        });

        static::created(function ($task) {
            if ($task->assigned_to) {
                $task->assignedTo->notify(new TaskAssignedNotification($task));
            }
        });

        static::updating(function ($task) {
            if ($task->isDirty('assigned_to') && $task->assigned_to) {
                $task->assignedTo->notify(new TaskAssignedNotification($task));
            }
            
            if ($task->isDirty('status')) {
                $oldStatus = $task->getOriginal('status');
                $newStatus = $task->status;
                
                if ($task->assigned_to && $oldStatus !== $newStatus) {
                    $task->assignedTo->notify(new TaskStatusChangedNotification($task, $oldStatus, $newStatus));
                }
            }
        });

        static::addGlobalScope('teamAccess', function (Builder $builder) {
            if (Auth::check()) {
                $userTeamIds = Auth::user()->teams()->pluck('teams.id');
                $builder->whereIn('team_id', $userTeamIds);
            }
        });
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => '保留中',
            'in_progress' => '進行中',
            'review' => 'レビュー中',
            'completed' => '完了',
            default => $this->status,
        };
    }

    public function getPriorityLabelAttribute(): string
    {
        return match ($this->priority) {
            'low' => '低',
            'medium' => '中',
            'high' => '高',
            'urgent' => '緊急',
            default => $this->priority,
        };
    }

    public function scopeOverdue(Builder $query): Builder
    {
        return $query->where('due_date', '<', now()->toDateString())
            ->whereIn('status', ['pending', 'in_progress', 'review']);
    }
}
