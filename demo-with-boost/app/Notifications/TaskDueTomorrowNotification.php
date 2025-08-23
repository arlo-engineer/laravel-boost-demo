<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskDueTomorrowNotification extends Notification implements ShouldQueue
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

        if ($settings->task_due_tomorrow_database) {
            $channels[] = 'database';
        }

        if ($settings->task_due_tomorrow_email) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('タスクの期限が明日です')
            ->markdown('mail.task-due-tomorrow', [
                'task' => $this->task,
                'assignedTo' => $notifiable,
                'url' => url('/tasks/' . $this->task->id),
            ]);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'task_title' => $this->task->title,
            'message' => "タスク「{$this->task->title}」の期限が明日（{$this->task->due_date->format('Y-m-d')}）です。",
            'due_date' => $this->task->due_date->format('Y-m-d'),
        ];
    }
}
