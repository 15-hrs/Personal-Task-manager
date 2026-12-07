@extends('layouts.app')

@section('title', 'Edit task')
@section('heading', 'Edit task')
@section('subheading', $task->category?->name ?? 'Uncategorised')

@section('content')
    <div class="page-head">
        <div>
            <h2>{{ $task->title }}</h2>
            <p class="lede">
                Created {{ $task->created_at->format('M j, Y') }}
                @if ($task->completed_at) · finished {{ $task->completed_at->diffForHumans() }}@endif
            </p>
        </div>
        <a href="{{ route('tasks.index') }}" class="btn btn-sm">Back to tasks</a>
    </div>

    <div class="stack" style="gap:16px">
        <section class="card">
            <form method="POST" action="{{ route('tasks.update', $task) }}">
                @csrf
                @method('PUT')

                @include('partials.task-fields', ['task' => $task, 'categories' => $categories])

                <div class="modal-foot" style="margin:16px -18px -18px; border-radius:0 0 var(--radius-lg) var(--radius-lg)">
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </section>

        <section class="card">
            <div class="card-head"><h3>Task history</h3></div>
            <div class="priority-list" style="font-size:0.84rem">
                <div class="priority-row" style="grid-template-columns: 130px 1fr">
                    <span class="hint">Status</span>
                    <span>{{ $task->status_label }}</span>
                </div>
                <div class="priority-row" style="grid-template-columns: 130px 1fr">
                    <span class="hint">Priority</span>
                    <span>{{ $task->priority_label }}</span>
                </div>
                <div class="priority-row" style="grid-template-columns: 130px 1fr">
                    <span class="hint">Repeats</span>
                    <span>{{ $task->recurrence_label ?? 'No' }}</span>
                </div>
                <div class="priority-row" style="grid-template-columns: 130px 1fr">
                    <span class="hint">Last updated</span>
                    <span>{{ $task->updated_at->diffForHumans() }}</span>
                </div>
            </div>

            <div style="display:flex;gap:8px;margin-top:18px;flex-wrap:wrap">
                <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-sm">
                        {{ $task->status === 'completed' ? 'Reopen task' : 'Mark as done' }}
                    </button>
                </form>

                <form method="POST" action="{{ route('tasks.destroy', $task) }}" data-confirm="Delete “{{ $task->title }}”?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete task</button>
                </form>
            </div>
        </section>
    </div>
@endsection
