<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $month = $request->filled('month')
            ? Carbon::createFromFormat('Y-m', $request->input('month'))->startOfMonth()
            : now()->startOfMonth();

        $start = $month->copy()->startOfWeek(Carbon::MONDAY);
        $end = $month->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $tasks = Task::ownedBy($user)
            ->with(['category', 'tags'])
            ->whereBetween('due_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
            ->orderBy('due_at')
            ->get()
            ->groupBy(fn (Task $task) => $task->due_at->toDateString());

        $weeks = collect();
        $cursor = $start->copy();

        while ($cursor->lte($end)) {
            $week = collect();
            for ($i = 0; $i < 7; $i++) {
                $week->push($cursor->copy());
                $cursor->addDay();
            }
            $weeks->push($week);
        }

        $unscheduled = Task::ownedBy($user)
            ->open()
            ->whereNull('due_at')
            ->with('category')
            ->latest()
            ->limit(8)
            ->get();

        return view('calendar.index', [
            'month' => $month,
            'weeks' => $weeks,
            'tasks' => $tasks,
            'unscheduled' => $unscheduled,
            'prev' => $month->copy()->subMonth()->format('Y-m'),
            'next' => $month->copy()->addMonth()->format('Y-m'),
        ]);
    }
}
