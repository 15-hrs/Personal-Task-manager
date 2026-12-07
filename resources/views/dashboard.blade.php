@extends('layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading', now()->format('l, F j'))

@section('content')
    @php
        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
        $firstName = explode(' ', trim(auth()->user()->name))[0];
        $ringCircumference = 2 * M_PI * 46;
        $ringOffset = $ringCircumference - ($ringCircumference * $summary['today_progress'] / 100);
        $peak = max(1, $series->max('count'));
    @endphp

    <div class="page-head">
        <div>
            <h2>{{ $greeting }}, {{ $firstName }}.</h2>
            <p class="lede">
                @if ($summary['due_today'] > 0)
                    {{ $summary['due_today'] }} {{ Str::plural('task', $summary['due_today']) }} on today's list,
                    {{ $summary['overdue'] }} overdue.
                @elseif ($summary['open'] > 0)
                    Nothing due today. {{ $summary['open'] }} open {{ Str::plural('task', $summary['open']) }} in the queue.
                @else
                    The board is clear. Add something when you're ready.
                @endif
            </p>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <a href="{{ route('export.pdf') }}" class="btn btn-sm">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
                PDF
            </a>
            <a href="{{ route('export.excel') }}" class="btn btn-sm">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M3 15h18M9 3v18M15 3v18"/></svg>
                Excel
            </a>
        </div>
    </div>

    <section class="stat-row" aria-label="Key numbers">
        <article class="stat tone-accent">
            <span class="stat-label">Due today</span>
            <span class="stat-value">{{ $summary['due_today'] }}</span>
            <span class="stat-foot">{{ $summary['completed_today'] }} finished already</span>
        </article>
        <article class="stat tone-danger">
            <span class="stat-label">Overdue</span>
            <span class="stat-value">{{ $summary['overdue'] }}</span>
            <span class="stat-foot">{{ $summary['overdue'] ? 'Needs attention' : 'All caught up' }}</span>
        </article>
        <article class="stat tone-info">
            <span class="stat-label">In progress</span>
            <span class="stat-value">{{ $summary['in_progress'] }}</span>
            <span class="stat-foot">{{ $summary['open'] }} open in total</span>
        </article>
        <article class="stat tone-ok">
            <span class="stat-label">Done this week</span>
            <span class="stat-value">{{ $summary['completed_week'] }}</span>
            <span class="stat-foot">{{ $summary['rate'] }}% of all tasks complete</span>
        </article>
    </section>

    <div class="dash-grid">
        <div class="stack">
            <section class="card">
                <div class="card-head">
                    <h3>Today</h3>
                    <a href="{{ route('tasks.index', ['view' => 'today']) }}" class="link">View all</a>
                </div>

                @if ($today->isEmpty())
                    <div class="empty">
                        <span class="glyph">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                        </span>
                        <h4>Nothing scheduled for today</h4>
                        <p>Pull something forward from Up next, or add a task with today's date.</p>
                    </div>
                @else
                    <div class="task-list">
                        @foreach ($today as $task)
                            @include('partials.task-item', ['task' => $task])
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="card">
                <div class="card-head">
                    <h3>Up next</h3>
                    <a href="{{ route('tasks.index', ['view' => 'upcoming']) }}" class="link">Next two weeks</a>
                </div>

                @if ($upcoming->isEmpty())
                    <div class="empty">
                        <p>No dated tasks in the next seven days.</p>
                    </div>
                @else
                    <div class="task-list">
                        @foreach ($upcoming as $task)
                            @include('partials.task-item', ['task' => $task, 'showSubtasks' => false])
                        @endforeach
                    </div>
                @endif
            </section>

            @if ($overdue->isNotEmpty())
                <section class="card">
                    <div class="card-head">
                        <h3>Overdue</h3>
                        <a href="{{ route('tasks.index', ['view' => 'overdue']) }}" class="link">Reschedule</a>
                    </div>
                    <div class="task-list">
                        @foreach ($overdue as $task)
                            @include('partials.task-item', ['task' => $task, 'showSubtasks' => false])
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        <div class="stack">
            <section class="card ring-card">
                <div class="ring">
                    <svg viewBox="0 0 108 108" aria-hidden="true">
                        <circle class="ring-track" cx="54" cy="54" r="46" fill="none" stroke-width="8"/>
                        <circle class="ring-value" cx="54" cy="54" r="46" fill="none" stroke-width="8"
                                stroke-dasharray="{{ round($ringCircumference, 2) }}"
                                stroke-dashoffset="{{ round($ringOffset, 2) }}"/>
                    </svg>
                    <div class="ring-center">
                        <strong>{{ $summary['today_progress'] }}%</strong>
                        <span>today</span>
                    </div>
                </div>
                <div class="ring-copy">
                    <h3>Today's pace</h3>
                    <p>
                        {{ $summary['completed_today'] }} done, {{ $summary['due_today'] }} still due today.
                        Overall completion sits at {{ $summary['rate'] }}%.
                    </p>
                </div>
            </section>

            <section class="card">
                <div class="card-head">
                    <h3>Last seven days</h3>
                    <span class="hint">{{ $summary['completed_week'] }} completed</span>
                </div>
                <div class="chart" role="img" aria-label="Tasks completed per day over the last week">
                    @foreach ($series as $day)
                        <div class="chart-col {{ $day['date']->isToday() ? 'is-today' : '' }}">
                            <span class="chart-count">{{ $day['count'] }}</span>
                            <div class="chart-bar" style="height: {{ max(4, (int) round($day['count'] / $peak * 84)) }}px"></div>
                            <span class="chart-day">{{ $day['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="card">
                <div class="card-head"><h3>Open by priority</h3></div>
                <div class="priority-list">
                    @foreach ($priorities as $priority)
                        <div class="priority-row priority-{{ $priority['key'] }}">
                            <span>{{ $priority['label'] }}</span>
                            <span class="priority-track">
                                <span class="priority-fill" style="width: {{ $priority['share'] }}%"></span>
                            </span>
                            <span class="count">{{ $priority['count'] }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="card">
                <div class="card-head">
                    <h3>Categories</h3>
                    <a href="{{ route('organize') }}" class="link">Manage</a>
                </div>

                @if ($categories->isEmpty())
                    <div class="empty"><p>No categories yet. Group tasks from Organize.</p></div>
                @else
                    <div class="priority-list">
                        @foreach ($categories as $category)
                            <a href="{{ route('tasks.index', ['category' => $category->id]) }}" class="org-item">
                                <span class="swatch-lg" style="background: {{ $category->color }}"></span>
                                <span class="org-name">{{ $category->name }}</span>
                                <span class="org-count">{{ $category->open_count }} open</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>

            @if ($recentlyDone->isNotEmpty())
                <section class="card">
                    <div class="card-head">
                        <h3>Recently finished</h3>
                        <a href="{{ route('tasks.index', ['status' => 'completed']) }}" class="link">History</a>
                    </div>
                    <div class="task-list">
                        @foreach ($recentlyDone as $task)
                            <div class="task is-done priority-{{ $task->priority }}">
                                <div class="task-body">
                                    <span class="task-title">{{ $task->title }}</span>
                                    <div class="task-meta">
                                        <span>{{ $task->completed_at?->diffForHumans() }}</span>
                                        @if ($task->category)
                                            <span class="meta-dot"></span>
                                            <span>{{ $task->category->name }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
@endsection
