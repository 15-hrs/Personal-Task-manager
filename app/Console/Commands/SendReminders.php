<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class SendReminders extends Command
{
    protected $signature = 'tasks:remind';

    protected $description = 'Turn due task reminders into in-app notifications';

    public function handle(): int
    {
        $due = Task::query()
            ->whereNotNull('remind_at')
            ->whereNull('reminded_at')
            ->where('remind_at', '<=', now())
            ->whereIn('status', ['pending', 'in_progress'])
            ->with('user')
            ->get();

        $sent = 0;

        foreach ($due as $task) {
            if (! $task->user?->reminders_enabled) {
                $task->update(['reminded_at' => now()]);

                continue;
            }

            $task->user->notifications()->create([
                'task_id' => $task->id,
                'type' => 'reminder',
                'title' => 'Reminder: '.$task->title,
                'body' => $task->due_at
                    ? 'Due '.$task->due_at->diffForHumans()
                    : 'No due date set',
            ]);

            $task->update(['reminded_at' => now()]);
            $sent++;
        }

        $this->info("Sent {$sent} reminder(s).");

        return self::SUCCESS;
    }
}
