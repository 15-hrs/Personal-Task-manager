<?php

namespace App\Services;

use App\Models\Task;
use Carbon\CarbonInterface;

class RecurrenceService
{
    /**
     * When a recurring task is completed, queue up its next occurrence.
     * Returns the newly created task, or null when the series has ended.
     */
    public function spawnNext(Task $task): ?Task
    {
        if (! $task->recurrence || $task->status !== 'completed') {
            return null;
        }

        $next = $this->nextDueDate($task);

        if (! $next || ($task->recurrence_until && $next->gt($task->recurrence_until->endOfDay()))) {
            return null;
        }

        $copy = $task->replicate([
            'completed_at', 'reminded_at', 'created_at', 'updated_at',
        ]);

        $offset = ($task->remind_at && $task->due_at)
            ? $task->remind_at->getTimestamp() - $task->due_at->getTimestamp()
            : null;

        $copy->status = 'pending';
        $copy->due_at = $next;
        $copy->remind_at = $offset !== null ? $next->copy()->addSeconds($offset) : null;
        $copy->series_id = $task->series_id ?? $task->id;
        $copy->position = $task->position;
        $copy->save();

        foreach ($task->subtasks as $subtask) {
            $copy->subtasks()->create([
                'title' => $subtask->title,
                'is_done' => false,
                'position' => $subtask->position,
            ]);
        }

        $copy->tags()->sync($task->tags->pluck('id'));

        return $copy;
    }

    private function nextDueDate(Task $task): ?CarbonInterface
    {
        $base = ($task->due_at ?? now())->copy();
        $step = max(1, $task->recurrence_interval);

        return match ($task->recurrence) {
            'daily' => $base->addDays($step),
            'weekly' => $base->addWeeks($step),
            'monthly' => $base->addMonthsNoOverflow($step),
            'yearly' => $base->addYearsNoOverflow($step),
            default => null,
        };
    }
}
