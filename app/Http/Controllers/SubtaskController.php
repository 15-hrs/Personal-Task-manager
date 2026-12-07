<?php

namespace App\Http\Controllers;

use App\Models\Subtask;
use App\Models\Task;
use Illuminate\Http\Request;

class SubtaskController extends Controller
{
    public function store(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 404);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $subtask = $task->subtasks()->create([
            'title' => $validated['title'],
            'position' => $task->subtasks()->max('position') + 1,
        ]);

        if ($request->wantsJson()) {
            return response()->json(['id' => $subtask->id, 'title' => $subtask->title]);
        }

        return back();
    }

    public function toggle(Request $request, Subtask $subtask)
    {
        abort_unless($subtask->task->user_id === $request->user()->id, 404);

        $subtask->update(['is_done' => ! $subtask->is_done]);

        if ($request->wantsJson()) {
            return response()->json([
                'is_done' => $subtask->is_done,
                'progress' => $subtask->task->fresh()->subtask_progress,
            ]);
        }

        return back();
    }

    public function destroy(Request $request, Subtask $subtask)
    {
        abort_unless($subtask->task->user_id === $request->user()->id, 404);

        $subtask->delete();

        return back();
    }
}
