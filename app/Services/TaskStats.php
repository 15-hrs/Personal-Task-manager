<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class TaskStats
{
    public function __construct(private User $user) {}

    /**
     * Headline numbers for the dashboard.
     */
    public function summary(): array
    {
        $base = Task::ownedBy($this->user);

        $open = (clone $base)->open()->count();
        $dueToday = (clone $base)->dueToday()->count();
        $overdue = (clone $base)->overdue()->count();
        $inProgress = (clone $base)->where('status', 'in_progress')->count();
        $completedWeek = (clone $base)->completed()
            ->where('completed_at', '>=', now()->subDays(6)->startOfDay())
            ->count();
        $completedToday = (clone $base)->completed()->whereDate('completed_at', today())->count();
        $total = (clone $base)->count();
        $done = (clone $base)->completed()->count();

        return [
            'open' => $open,
            'due_today' => $dueToday,
            'overdue' => $overdue,
            'in_progress' => $inProgress,
            'completed_week' => $completedWeek,
            'completed_today' => $completedToday,
            'total' => $total,
            'done' => $done,
            'rate' => $total > 0 ? (int) round($done / $total * 100) : 0,
            'today_progress' => ($completedToday + $dueToday) > 0
                ? (int) round($completedToday / max(1, $completedToday + $dueToday) * 100)
                : 0,
        ];
    }

    /**
     * Completions per day for the trailing window, oldest first.
     *
     * @return Collection<int, array{date: CarbonImmutable, label: string, count: int}>
     */
    public function completionSeries(int $days = 7): Collection
    {
        $start = CarbonImmutable::today()->subDays($days - 1);

        $counts = Task::ownedBy($this->user)
            ->completed()
            ->where('completed_at', '>=', $start)
            ->get(['completed_at'])
            ->groupBy(fn (Task $task) => $task->completed_at->toDateString())
            ->map->count();

        return collect(range(0, $days - 1))->map(function (int $offset) use ($start, $counts) {
            $date = $start->addDays($offset);

            return [
                'date' => $date,
                'label' => $date->format('D'),
                'count' => (int) ($counts[$date->toDateString()] ?? 0),
            ];
        });
    }

    /**
     * Task count per category, biggest first.
     */
    public function byCategory(): Collection
    {
        return $this->user->categories()
            ->withCount(['tasks as open_count' => fn ($q) => $q->open()])
            ->withCount('tasks as total_count')
            ->orderByDesc('total_count')
            ->get();
    }

    /**
     * Share of open tasks per priority.
     */
    public function byPriority(): array
    {
        $rows = Task::ownedBy($this->user)
            ->open()
            ->selectRaw('priority, count(*) as aggregate')
            ->groupBy('priority')
            ->pluck('aggregate', 'priority');

        $total = max(1, $rows->sum());

        return collect(Task::PRIORITIES)
            ->map(fn (string $label, string $key) => [
                'key' => $key,
                'label' => $label,
                'count' => (int) ($rows[$key] ?? 0),
                'share' => (int) round(((int) ($rows[$key] ?? 0)) / $total * 100),
            ])
            ->values()
            ->all();
    }

    public function weeklyLoad(): Collection
    {
        return collect(range(0, 6))->map(function (int $offset) {
            $date = CarbonImmutable::today()->addDays($offset);

            return [
                'date' => $date,
                'count' => Task::ownedBy($this->user)->open()->whereDate('due_at', $date)->count(),
            ];
        });
    }
}
