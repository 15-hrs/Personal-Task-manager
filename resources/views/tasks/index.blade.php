@extends('layouts.app')

@section('title', 'Tasks')
@section('heading', 'Tasks')
@section('subheading', $counts['active'].' open · '.$counts['all'].' total')

@section('content')
    @php
        $currentView = $filters['view'] ?? null;
        $currentStatus = $filters['status'] ?? null;
        $tabs = [
            ['key' => 'all', 'label' => 'All', 'count' => $counts['all'], 'params' => []],
            ['key' => 'active', 'label' => 'Open', 'count' => $counts['active'], 'params' => ['status' => 'active']],
            ['key' => 'today', 'label' => 'Today', 'count' => $counts['today'], 'params' => ['view' => 'today']],
            ['key' => 'upcoming', 'label' => 'Upcoming', 'count' => $counts['upcoming'], 'params' => ['view' => 'upcoming']],
            ['key' => 'overdue', 'label' => 'Overdue', 'count' => $counts['overdue'], 'params' => ['view' => 'overdue']],
            ['key' => 'completed', 'label' => 'Done', 'count' => $counts['completed'], 'params' => ['status' => 'completed']],
        ];
        $activeTab = $currentView ?? $currentStatus ?? 'all';
        if ($activeTab === 'active') {
            $activeTab = 'active';
        }
        $query = request()->query();
    @endphp

    <div class="page-head">
        <div>
            <h2>Everything in one list</h2>
            <p class="lede">Filter by status, priority, category or tag. Click a task name to edit it.</p>
        </div>
        <div class="dropdown">
            <button type="button" class="btn btn-sm" data-dropdown="export-panel">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="M7 10l5 5 5-5"/><path d="M12 15V3"/></svg>
                Export
            </button>
            <div class="dropdown-panel" id="export-panel">
                <a class="dropdown-item" href="{{ route('export.pdf', $query) }}">PDF · printable list</a>
                <a class="dropdown-item" href="{{ route('export.excel', $query) }}">Excel · .xlsx workbook</a>
                <a class="dropdown-item" href="{{ route('export.csv', $query) }}">CSV · plain text</a>
            </div>
        </div>
    </div>

    <nav class="tabs" aria-label="Task views">
        @foreach ($tabs as $tab)
            <a href="{{ route('tasks.index', $tab['params']) }}"
               class="tab {{ $activeTab === $tab['key'] ? 'is-active' : '' }}">
                {{ $tab['label'] }}<span class="n">{{ $tab['count'] }}</span>
            </a>
        @endforeach
    </nav>

    <form method="GET" action="{{ route('tasks.index') }}" class="toolbar">
        @if ($filters['view'] ?? null)
            <input type="hidden" name="view" value="{{ $filters['view'] }}">
        @endif

        <div class="grow">
            <input class="input" type="search" name="q" value="{{ $filters['q'] ?? '' }}"
                   placeholder="Search titles, notes, tags…" aria-label="Search tasks" data-live-search>
        </div>

        <select class="select" name="status" aria-label="Status" data-auto-submit style="width:auto">
            <option value="">Any status</option>
            <option value="active" @selected(($filters['status'] ?? '') === 'active')>Open</option>
            @foreach (\App\Models\Task::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>

        <select class="select" name="priority" aria-label="Priority" data-auto-submit style="width:auto">
            <option value="">Any priority</option>
            @foreach (\App\Models\Task::PRIORITIES as $value => $label)
                <option value="{{ $value }}" @selected(($filters['priority'] ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>

        <select class="select" name="category" aria-label="Category" data-auto-submit style="width:auto">
            <option value="">Any category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) ($filters['category'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>

        <select class="select" name="tag" aria-label="Tag" data-auto-submit style="width:auto">
            <option value="">Any tag</option>
            @foreach ($tags as $tag)
                <option value="{{ $tag->id }}" @selected((string) ($filters['tag'] ?? '') === (string) $tag->id)>{{ $tag->name }}</option>
            @endforeach
        </select>

        <select class="select" name="sort" aria-label="Sort" data-auto-submit style="width:auto">
            <option value="">Smart order</option>
            <option value="due" @selected(($filters['sort'] ?? '') === 'due')>Due date</option>
            <option value="priority" @selected(($filters['sort'] ?? '') === 'priority')>Priority</option>
            <option value="created" @selected(($filters['sort'] ?? '') === 'created')>Newest</option>
            <option value="oldest" @selected(($filters['sort'] ?? '') === 'oldest')>Oldest</option>
            <option value="alpha" @selected(($filters['sort'] ?? '') === 'alpha')>A–Z</option>
        </select>

        <button type="submit" class="btn btn-sm">Apply</button>
        @if (count(array_filter($filters)))
            <a href="{{ route('tasks.index') }}" class="btn btn-ghost btn-sm">Reset</a>
        @endif
    </form>

    <section class="card" style="padding: 6px 18px">
        @if ($tasks->isEmpty())
            <div class="empty">
                <span class="glyph">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                </span>
                <h4>{{ count(array_filter($filters)) ? 'No tasks match those filters' : 'Your list is empty' }}</h4>
                <p>{{ count(array_filter($filters)) ? 'Try clearing a filter or searching for something else.' : 'Add the first task and the dashboard will start filling in.' }}</p>
                @if (count(array_filter($filters)))
                    <a href="{{ route('tasks.index') }}" class="btn btn-sm">Clear filters</a>
                @else
                    <button type="button" class="btn btn-primary btn-sm" data-modal-open="task-modal">Add a task</button>
                @endif
            </div>
        @else
            <div class="task-list">
                @foreach ($tasks as $task)
                    @include('partials.task-item', ['task' => $task])
                @endforeach
            </div>
        @endif
    </section>

    @if ($tasks->hasPages())
        <nav class="pager" aria-label="Pagination">
            <span>Showing {{ $tasks->firstItem() }}–{{ $tasks->lastItem() }} of {{ $tasks->total() }}</span>
            <div class="pager-links">
                @if ($tasks->onFirstPage())
                    <span aria-disabled="true">‹</span>
                @else
                    <a href="{{ $tasks->previousPageUrl() }}" aria-label="Previous page">‹</a>
                @endif

                @foreach ($tasks->getUrlRange(max(1, $tasks->currentPage() - 2), min($tasks->lastPage(), $tasks->currentPage() + 2)) as $page => $url)
                    @if ($page === $tasks->currentPage())
                        <span class="is-current" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($tasks->hasMorePages())
                    <a href="{{ $tasks->nextPageUrl() }}" aria-label="Next page">›</a>
                @else
                    <span aria-disabled="true">›</span>
                @endif
            </div>
        </nav>
    @endif
@endsection
