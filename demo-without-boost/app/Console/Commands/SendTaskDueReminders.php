<?php

namespace App\Console\Commands;

use App\Models\Task;
use App\Notifications\TaskDueTomorrowNotification;
use App\Notifications\TaskOverdueNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendTaskDueReminders extends Command
{
    protected $signature = 'tasks:send-due-reminders';
    
    protected $description = 'Send notifications for tasks due tomorrow and overdue tasks';

    public function handle()
    {
        $this->sendDueTomorrowReminders();
        $this->sendOverdueReminders();
        
        $this->info('Task due reminders sent successfully.');
    }

    private function sendDueTomorrowReminders()
    {
        $tasksDueTomorrow = Task::withoutGlobalScopes()
            ->whereDate('due_date', now()->addDay()->toDateString())
            ->whereIn('status', ['pending', 'in_progress', 'review'])
            ->whereNotNull('assigned_to')
            ->with(['assignedTo', 'createdBy'])
            ->get();

        $count = 0;
        foreach ($tasksDueTomorrow as $task) {
            if ($task->assignedTo) {
                $task->assignedTo->notify(new TaskDueTomorrowNotification($task));
                $count++;
            }
        }

        $this->info("Sent {$count} due tomorrow notifications.");
        Log::info("Sent {$count} task due tomorrow notifications.");
    }

    private function sendOverdueReminders()
    {
        $overdueTasks = Task::withoutGlobalScopes()
            ->whereDate('due_date', '<', now()->toDateString())
            ->whereIn('status', ['pending', 'in_progress', 'review'])
            ->whereNotNull('assigned_to')
            ->with(['assignedTo', 'createdBy'])
            ->get();

        $count = 0;
        foreach ($overdueTasks as $task) {
            if ($task->assignedTo) {
                $task->assignedTo->notify(new TaskOverdueNotification($task));
                $count++;
            }
        }

        $this->info("Sent {$count} overdue notifications.");
        Log::info("Sent {$count} task overdue notifications.");
    }
}
