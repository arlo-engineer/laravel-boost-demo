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

    public function __construct(public Task $task)
    {
        //
    }

    public function via(object $notifiable): array
    {
        $settings = $notifiable->notificationSetting;
        $channels = [];

        if (!$settings) {
            return ['database', 'mail'];
        }

        if ($settings->task_overdue_database) {
            $channels[] = 'database';
        }

        if ($settings->task_overdue_email) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('タスクが期限切れです')
            ->markdown('mail.task-overdue', [
                'task' => $this->task,
                'assignedTo' => $notifiable,
                'url' => url('/tasks/' . $this->task->id),
            ]);
    }

    public function toArray(object $notifiable): array
    {
        $daysOverdue = now()->diffInDays($this->task->due_date);

        return [
            'task_id' => $this->task->id,
            'task_title' => $this->task->title,
            'message' => "タスク「{$this->task->title}」が期限切れです（{$daysOverdue}日経過）。",
            'due_date' => $this->task->due_date->format('Y-m-d'),
            'days_overdue' => $daysOverdue,
        ];
    }
}
