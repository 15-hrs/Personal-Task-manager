<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Services\TaskStats;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $stats = new TaskStats($user);

        $today = Task::ownedBy($user)
            ->with(['category', 'tags'])
            ->withCount(['subtasks', 'subtasks as subtasks_done_count' => fn ($q) => $q->where('is_done', true)])
            ->dueToday()
            ->orderByRaw("CASE priority WHEN 'urgent' THEN 0 WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")
            ->orderBy('due_at')
            ->get();

        $overdue = Task::ownedBy($user)
            ->with('category')
            ->overdue()
            ->orderBy('due_at')
            ->limit(4)
            ->get();

        $upcoming = Task::ownedBy($user)
            ->with('category')
            ->upcoming(7)
            ->orderBy('due_at')
            ->limit(5)
            ->get();

        $recentlyDone = Task::ownedBy($user)
            ->with('category')
            ->completed()
            ->latest('completed_at')
            ->limit(4)
            ->get();

        return view('dashboard', [
            'summary' => $stats->summary(),
            'series' => $stats->completionSeries(7),
            'categories' => $stats->byCategory(),
            'priorities' => $stats->byPriority(),
            'weekLoad' => $stats->weeklyLoad(),
            'today' => $today,
            'overdue' => $overdue,
            'upcoming' => $upcoming,
            'recentlyDone' => $recentlyDone,
        ]);
    }
}
