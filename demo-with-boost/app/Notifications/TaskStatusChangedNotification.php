<?php

namespace App\Notifications;

use App\Models\Task;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskStatusChangedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Task $task, public string $oldStatus, public User $changedBy)
    {
        //
    }

    public function via(object $notifiable): array
    {
        $settings = $notifiable->notificationSetting;
        $channels = [];

        if (!$settings) {
            return ['database'];
        }

        if ($settings->task_status_changed_database) {
            $channels[] = 'database';
        }

        if ($settings->task_status_changed_email) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('タスクのステータスが変更されました')
            ->markdown('mail.task-status-changed', [
                'task' => $this->task,
                'oldStatus' => $this->oldStatus,
                'newStatus' => $this->task->status,
                'changedBy' => $this->changedBy,
                'assignedTo' => $notifiable,
                'url' => url('/tasks/' . $this->task->id),
            ]);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'task_title' => $this->task->title,
            'old_status' => $this->oldStatus,
            'new_status' => $this->task->status,
            'changed_by' => $this->changedBy->name,
            'message' => "タスク「{$this->task->title}」のステータスが「{$this->oldStatus}」から「{$this->task->status}」に変更されました。",
        ];
    }
}
