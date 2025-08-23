<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskOverdueNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Task $task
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
            ->subject('タスクの期限が過ぎています')
            ->markdown('emails.notifications.task-overdue', [
                'task' => $this->task,
                'user' => $notifiable,
                'url' => url("/tasks/{$this->task->id}")
            ]);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'task_overdue',
            'task_id' => $this->task->id,
            'task_title' => $this->task->title,
            'due_date' => $this->task->due_date?->format('Y-m-d'),
            'priority' => $this->task->priority,
            'days_overdue' => now()->diffInDays($this->task->due_date),
            'url' => url("/tasks/{$this->task->id}")
        ];
    }

    private function shouldSendEmail(object $notifiable): bool
    {
        return $notifiable->notificationSettings
            ? $notifiable->notificationSettings->email_task_overdue
            : true;
    }
}
