@extends('layouts.app')

@section('title', 'Notifications')
@section('heading', 'Notifications')
@section('subheading', 'Reminders and updates')

@section('content')
    <div class="page-head">
        <div>
            <h2>What happened</h2>
            <p class="lede">Reminders land here when their time arrives.</p>
        </div>
        @if ($notifications->whereNull('read_at')->count() > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button type="submit" class="btn btn-sm">Mark all read</button>
            </form>
        @endif
    </div>

    <section class="card" style="padding: 6px 18px">
        @if ($notifications->isEmpty())
            <div class="empty">
                <span class="glyph">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 1 0-12 0c0 6-2 7-2 7h16s-2-1-2-7"/><path d="M10.3 20a2 2 0 0 0 3.4 0"/></svg>
                </span>
                <h4>Nothing here yet</h4>
                <p>Add a reminder to a task and it will show up at the right time.</p>
            </div>
        @else
            <div class="task-list">
                @foreach ($notifications as $notification)
                    <div class="task {{ $notification->read_at ? '' : 'priority-medium' }}">
                        <div class="task-body">
                            <span class="task-title">{{ $notification->title }}</span>
                            <div class="task-meta">
                                <span>{{ $notification->created_at->diffForHumans() }}</span>
                                @if ($notification->body)
                                    <span class="meta-dot"></span>
                                    <span>{{ $notification->body }}</span>
                                @endif
                                @unless ($notification->read_at)
                                    <span class="pill pill-accent">New</span>
                                @endunless
                            </div>
                        </div>
                        @unless ($notification->read_at)
                            <form method="POST" action="{{ route('notifications.read', $notification) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-ghost btn-sm">Mark read</button>
                            </form>
                        @endunless
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    @if ($notifications->hasPages())
        <div class="pager">
            <span>Page {{ $notifications->currentPage() }} of {{ $notifications->lastPage() }}</span>
            <div class="pager-links">
                @if (! $notifications->onFirstPage())
                    <a href="{{ $notifications->previousPageUrl() }}">‹</a>
                @endif
                @if ($notifications->hasMorePages())
                    <a href="{{ $notifications->nextPageUrl() }}">›</a>
                @endif
            </div>
        </div>
    @endif
@endsection
