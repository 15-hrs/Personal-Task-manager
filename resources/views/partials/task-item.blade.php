@php
    $showSubtasks = $showSubtasks ?? true;
    $done = $task->status === 'completed';
@endphp

<div class="task priority-{{ $task->priority }} {{ $done ? 'is-done' : '' }}">
    <form method="POST" action="{{ route('tasks.toggle', $task) }}" class="check-form" data-toggle-task>
        @csrf
        @method('PATCH')
        <button type="submit" class="task-check {{ $done ? 'is-checked' : '' }}"
                aria-label="{{ $done ? 'Mark as not done' : 'Mark as done' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
        </button>
    </form>

    <div class="task-body">
        <a href="{{ route('tasks.edit', $task) }}" class="task-title">{{ $task->title }}</a>

        <div class="task-meta">
            @if ($task->category)
                <span class="pill">
                    <span class="swatch" style="--tone: {{ $task->category->color }}"></span>
                    {{ $task->category->name }}
                </span>
            @endif

            @if ($task->due_label)
                <span class="task-due {{ $task->is_overdue ? 'is-overdue' : ($task->is_due_today ? 'is-today' : '') }}">
                    {{ $task->due_label }}
                </span>
            @endif

            <span class="pill js-status-pill {{ $done ? 'pill-ok' : ($task->status === 'in_progress' ? 'pill-info' : '') }}">
                {{ $task->status_label }}
            </span>

            @if ($task->recurrence)
                <span class="pill" title="Repeating task">↻ {{ $task->recurrence_label }}</span>
            @endif

            @foreach ($task->tags as $tag)
                <span class="pill">#{{ $tag->name }}</span>
            @endforeach

            @if ($task->subtask_progress !== null)
                <span class="subtask-progress">
                    <span class="subtask-bar"><span style="width: {{ $task->subtask_progress }}%"></span></span>
                    <span class="pct">{{ $task->subtask_progress }}%</span>
                </span>
            @endif
        </div>

        @if ($showSubtasks && $task->subtasks->isNotEmpty())
            <div class="subtasks">
                @foreach ($task->subtasks as $subtask)
                    <div class="subtask {{ $subtask->is_done ? 'is-done' : '' }}">
                        <button type="button" class="subtask-check {{ $subtask->is_done ? 'is-checked' : '' }}"
                                data-subtask-toggle="{{ route('subtasks.toggle', $subtask) }}"
                                aria-label="{{ $subtask->is_done ? 'Reopen step' : 'Complete step' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
                        </button>
                        <span>{{ $subtask->title }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="task-actions">
        <a href="{{ route('tasks.edit', $task) }}" class="icon-btn" aria-label="Edit task">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
        </a>
        <form method="POST" action="{{ route('tasks.destroy', $task) }}" data-confirm="Delete “{{ $task->title }}”?">
            @csrf
            @method('DELETE')
            <button type="submit" class="icon-btn" aria-label="Delete task">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M6 6l1 14h10l1-14"/></svg>
            </button>
        </form>
    </div>
</div>
