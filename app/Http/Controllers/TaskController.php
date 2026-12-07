<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Tag;
use App\Models\Task;
use App\Services\RecurrenceService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $filters = $request->only(['q', 'status', 'priority', 'category', 'tag', 'view', 'sort']);

        $tasks = Task::ownedBy($user)
            ->with(['category', 'tags'])
            ->withCount(['subtasks', 'subtasks as subtasks_done_count' => fn ($q) => $q->where('is_done', true)])
            ->filter([
                'search' => $filters['q'] ?? null,
                'status' => $filters['status'] ?? null,
                'priority' => $filters['priority'] ?? null,
                'category' => $filters['category'] ?? null,
                'tag' => $filters['tag'] ?? null,
                'view' => $filters['view'] ?? null,
            ])
            ->sort($filters['sort'] ?? null)
            ->paginate(20)
            ->withQueryString();

        return view('tasks.index', [
            'tasks' => $tasks,
            'filters' => $filters,
            'categories' => $user->categories()->orderBy('name')->get(),
            'tags' => $user->tags()->orderBy('name')->get(),
            'counts' => [
                'all' => Task::ownedBy($user)->count(),
                'active' => Task::ownedBy($user)->open()->count(),
                'today' => Task::ownedBy($user)->dueToday()->count(),
                'upcoming' => Task::ownedBy($user)->upcoming(14)->count(),
                'overdue' => Task::ownedBy($user)->overdue()->count(),
                'completed' => Task::ownedBy($user)->completed()->count(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $task = new Task($data);

        $task->user_id = $request->user()->id;
        $task->save();

        $this->syncTags($task, $request->input('tags'));
        $this->syncSubtasks($task, $request->input('subtasks', []));

        return redirect()->route('tasks.index')->with('status', 'Task added.');
    }

    public function edit(Request $request, Task $task)
    {
        $this->authorizeTask($request, $task);

        return view('tasks.edit', [
            'task' => $task->load(['tags', 'subtasks']),
            'categories' => $request->user()->categories()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Task $task, RecurrenceService $recurrence)
    {
        $this->authorizeTask($request, $task);

        $data = $this->validated($request);
        $wasCompleted = $task->status === 'completed';

        $task->fill($data)->save();

        $this->syncTags($task, $request->input('tags'));
        $this->syncSubtasks($task, $request->input('subtasks', []));

        if (! $wasCompleted && $task->status === 'completed') {
            $recurrence->spawnNext($task);
        }

        return redirect()->route('tasks.index')->with('status', 'Task updated.');
    }

    public function toggle(Request $request, Task $task, RecurrenceService $recurrence)
    {
        $this->authorizeTask($request, $task);

        $task->status = $task->status === 'completed' ? 'pending' : 'completed';
        $task->save();

        $next = null;

        if ($task->status === 'completed') {
            $next = $recurrence->spawnNext($task);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'status' => $task->status,
                'label' => $task->status_label,
                'next_due' => $next?->due_at?->toIso8601String(),
            ]);
        }

        return redirect()
            ->route('tasks.index')
            ->with('status', $task->status === 'completed' ? 'Nice, one down.' : 'Task reopened.');
    }

    public function status(Request $request, Task $task, RecurrenceService $recurrence)
    {
        $this->authorizeTask($request, $task);

        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Task::STATUSES))],
        ]);

        $wasCompleted = $task->status === 'completed';
        $task->status = $validated['status'];
        $task->save();

        if (! $wasCompleted && $task->status === 'completed') {
            $recurrence->spawnNext($task);
        }

        return redirect()->route('tasks.index')->with('status', 'Status updated.');
    }

    public function destroy(Request $request, Task $task)
    {
        $this->authorizeTask($request, $task);

        $task->delete();

        return redirect()->route('tasks.index')->with('status', 'Task deleted.');
    }

    /* ------------------------------------------------------------------ helpers */

    private function validated(Request $request): array
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(array_keys(Task::STATUSES))],
            'priority' => ['required', Rule::in(array_keys(Task::PRIORITIES))],
            'due_date' => ['nullable', 'date'],
            'due_time' => ['nullable', 'date_format:H:i'],
            'all_day' => ['nullable', 'boolean'],
            'category_id' => ['nullable', Rule::exists('categories', 'id')->where('user_id', $request->user()->id)],
            'recurrence' => ['nullable', Rule::in(array_keys(Task::RECURRENCES))],
            'recurrence_interval' => ['nullable', 'integer', 'min:1', 'max:365'],
            'recurrence_until' => ['nullable', 'date', 'after_or_equal:due_date'],
            'remind_at' => ['nullable', 'date'],
            'tags' => ['nullable', 'string', 'max:500'],
            'subtasks' => ['nullable', 'array', 'max:30'],
            'subtasks.*' => ['nullable', 'string', 'max:255'],
        ]);

        $allDay = $request->boolean('all_day');
        $dueAt = null;

        if ($request->filled('due_date')) {
            $dueAt = $allDay
                ? Carbon::parse($request->input('due_date'))->startOfDay()
                : Carbon::parse($request->input('due_date').' '.($request->input('due_time') ?: '23:59'));
        }

        return [
            'title' => $request->string('title')->trim()->value(),
            'description' => $request->filled('description') ? trim($request->input('description')) : null,
            'status' => $request->input('status'),
            'priority' => $request->input('priority'),
            'category_id' => $request->input('category_id') ?: null,
            'due_at' => $dueAt,
            'all_day' => $allDay,
            'recurrence' => $request->input('recurrence') ?: null,
            'recurrence_interval' => (int) ($request->input('recurrence_interval') ?: 1),
            'recurrence_until' => $request->filled('recurrence_until') ? $request->date('recurrence_until') : null,
            'remind_at' => $request->filled('remind_at') ? $request->date('remind_at') : null,
        ];
    }

    private function syncTags(Task $task, ?string $tags): void
    {
        $names = collect(explode(',', (string) $tags))
            ->map(fn ($tag) => Str::limit(trim($tag), 40, ''))
            ->filter()
            ->unique(fn ($tag) => mb_strtolower($tag))
            ->take(8);

        $ids = $names->map(function (string $name) use ($task) {
            return Tag::firstOrCreate([
                'user_id' => $task->user_id,
                'name' => $name,
            ])->id;
        });

        $task->tags()->sync($ids);
    }

    private function syncSubtasks(Task $task, array $titles): void
    {
        $titles = collect($titles)->map(fn ($t) => trim((string) $t))->filter()->values();

        $existing = $task->subtasks()->get()->keyBy('title');
        $keep = [];

        foreach ($titles as $index => $title) {
            $subtask = $existing->get($title) ?? $task->subtasks()->make(['title' => $title]);
            $subtask->position = $index;
            $subtask->save();
            $keep[] = $subtask->id;
        }

        $task->subtasks()->whereNotIn('id', $keep)->delete();
    }

    private function authorizeTask(Request $request, Task $task): void
    {
        abort_unless($task->user_id === $request->user()->id, 404);
    }
}
