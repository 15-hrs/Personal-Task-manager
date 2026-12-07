@extends('layouts.app')

@section('title', 'Calendar')
@section('heading', 'Calendar')
@section('subheading', $month->format('F Y'))

@section('content')
    <div class="page-head">
        <div>
            <h2>{{ $month->format('F Y') }}</h2>
            <p class="lede">Click any day to add a task with that due date. Tasks are colour-coded by category.</p>
        </div>
        <div class="cal-head" style="margin:0">
            <a href="{{ route('calendar', ['month' => $prev]) }}" class="icon-btn" aria-label="Previous month">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
            </a>
            <a href="{{ route('calendar') }}" class="btn btn-sm">Today</a>
            <a href="{{ route('calendar', ['month' => $next]) }}" class="icon-btn" aria-label="Next month">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
            </a>
        </div>
    </div>

    <div class="cal-grid" role="grid" aria-label="Month view">
        @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $day)
            <div class="cal-dow" role="columnheader">{{ $day }}</div>
        @endforeach

        @foreach ($weeks as $week)
            @foreach ($week as $day)
                @php
                    $key = $day->toDateString();
                    $dayTasks = $tasks->get($key, collect());
                @endphp
                <button type="button"
                        class="cal-day {{ $day->month !== $month->month ? 'is-outside' : '' }} {{ $day->isToday() ? 'is-today' : '' }}"
                        data-modal-open="task-modal"
                        data-date="{{ $key }}"
                        aria-label="Add a task on {{ $day->format('F j, Y') }}">
                    <span class="cal-date">{{ $day->day }}</span>

                    @foreach ($dayTasks->take(3) as $task)
                        <span class="cal-chip {{ $task->status === 'completed' ? 'is-done' : '' }}"
                              style="--chip: {{ $task->category->color ?? 'var(--accent)' }}">
                            {{ $task->title }}
                        </span>
                    @endforeach

                    @if ($dayTasks->count() > 3)
                        <span class="cal-more">+{{ $dayTasks->count() - 3 }} more</span>
                    @endif
                </button>
            @endforeach
        @endforeach
    </div>

    <section class="card" style="margin-top:16px">
        <div class="card-head">
            <h3>No due date</h3>
            <span class="hint">{{ $unscheduled->count() }} shown</span>
        </div>

        @if ($unscheduled->isEmpty())
            <div class="empty"><p>Every open task has a date. Nice.</p></div>
        @else
            <div class="task-list">
                @foreach ($unscheduled as $task)
                    <div class="task priority-{{ $task->priority }}">
                        <div class="task-body">
                            <a href="{{ route('tasks.edit', $task) }}" class="task-title">{{ $task->title }}</a>
                            <div class="task-meta">
                                <span class="pill">{{ $task->priority_label }}</span>
                                @if ($task->category)
                                    <span class="pill">
                                        <span class="swatch" style="--tone: {{ $task->category->color }}"></span>
                                        {{ $task->category->name }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection
