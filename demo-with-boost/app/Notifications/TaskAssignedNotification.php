<?php

namespace App\Notifications;

use App\Models\Task;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Task $task, public User $assignedBy)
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

        if ($settings->task_assigned_database) {
            $channels[] = 'database';
        }

        if ($settings->task_assigned_email) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('新しいタスクが割り当てられました')
            ->markdown('mail.task-assigned', [
                'task' => $this->task,
                'assignedBy' => $this->assignedBy,
                'assignedTo' => $notifiable,
                'url' => url('/tasks/' . $this->task->id),
            ]);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'task_title' => $this->task->title,
            'assigned_by' => $this->assignedBy->name,
            'message' => "新しいタスク「{$this->task->title}」が{$this->assignedBy->name}によって割り当てられました。",
            'due_date' => $this->task->due_date?->format('Y-m-d'),
        ];
    }
}
