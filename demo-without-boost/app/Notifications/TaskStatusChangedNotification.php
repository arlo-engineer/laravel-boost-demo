<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskStatusChangedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Task $task,
        public string $oldStatus,
        public string $newStatus
    ) {}

    public function via(object $notifiable): array
    {
        $channels = ['database'];
        
        if ($this->shouldSendEmail($notifiable)) {
            $channels[] = 'mail';
        }
        
        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('タスクのステータスが変更されました')
            ->markdown('emails.notifications.task-status-changed', [
                'task' => $this->task,
                'user' => $notifiable,
                'oldStatus' => $this->getStatusLabel($this->oldStatus),
                'newStatus' => $this->getStatusLabel($this->newStatus),
                'url' => url("/tasks/{$this->task->id}")
            ]);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'task_status_changed',
            'task_id' => $this->task->id,
            'task_title' => $this->task->title,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
            'old_status_label' => $this->getStatusLabel($this->oldStatus),
            'new_status_label' => $this->getStatusLabel($this->newStatus),
            'changed_by' => auth()->user()?->name,
            'url' => url("/tasks/{$this->task->id}")
        ];
    }

    private function shouldSendEmail(object $notifiable): bool
    {
        return $notifiable->notificationSettings
            ? $notifiable->notificationSettings->email_task_status_changed
            : true;
    }

    private function getStatusLabel(string $status): string
    {
        return match ($status) {
            'pending' => '保留中',
            'in_progress' => '進行中',
            'review' => 'レビュー中',
            'completed' => '完了',
            default => $status,
        };
    }
}
