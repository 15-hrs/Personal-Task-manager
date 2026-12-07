@extends('layouts.app')

@section('title', 'Organize')
@section('heading', 'Organize')
@section('subheading', 'Categories and tags')

@section('content')
    <div class="page-head">
        <div>
            <h2>Group your work</h2>
            <p class="lede">Categories colour the calendar and dashboard. Tags are lighter labels you can stack on a task.</p>
        </div>
    </div>

    <div class="org-grid">
        <section class="card">
            <div class="card-head">
                <h3>Categories</h3>
                <span class="hint">{{ $categories->count() }}</span>
            </div>

            <form method="POST" action="{{ route('categories.store') }}" style="display:flex;gap:8px;align-items:flex-end;margin-bottom:14px">
                @csrf
                <div class="field" style="flex:1">
                    <label for="category-name">New category</label>
                    <input id="category-name" class="input" type="text" name="name" required maxlength="60" placeholder="e.g. Client work">
                </div>
                <input class="color-input" type="color" name="color" value="#f5c518" aria-label="Category colour">
                <button type="submit" class="btn btn-sm">Add</button>
            </form>

            @if ($categories->isEmpty())
                <div class="empty"><p>No categories yet. Add one above.</p></div>
            @else
                @foreach ($categories as $category)
                    <div class="org-item">
                        <form method="POST" action="{{ route('categories.update', $category) }}" style="display:flex;align-items:center;gap:6px;flex:1;min-width:0">
                            @csrf
                            @method('PUT')
                            <input class="color-input" type="color" name="color" value="{{ $category->color }}" aria-label="Colour for {{ $category->name }}">
                            <input class="input" type="text" name="name" value="{{ $category->name }}" required maxlength="60"
                                   style="border-color:transparent;background:transparent;padding-left:4px;font-weight:500">
                            <button type="submit" class="btn btn-ghost btn-sm">Save</button>
                        </form>

                        <span class="org-count">{{ $category->open_count }} open</span>

                        <form method="POST" action="{{ route('categories.destroy', $category) }}" data-confirm="Remove “{{ $category->name }}”? Tasks stay, they just lose the category.">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="icon-btn" aria-label="Delete category" style="border-color:transparent">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M6 6l1 14h10l1-14"/></svg>
                            </button>
                        </form>
                    </div>
                @endforeach
            @endif
        </section>

        <section class="card">
            <div class="card-head">
                <h3>Tags</h3>
                <span class="hint">{{ $tags->count() }}</span>
            </div>

            <form method="POST" action="{{ route('tags.store') }}" style="display:flex;gap:8px;align-items:flex-end;margin-bottom:14px">
                @csrf
                <div class="field" style="flex:1">
                    <label for="tag-name">New tag</label>
                    <input id="tag-name" class="input" type="text" name="name" required maxlength="40" placeholder="e.g. deep-work">
                </div>
                <button type="submit" class="btn btn-sm">Add</button>
            </form>

            @if ($tags->isEmpty())
                <div class="empty"><p>No tags yet. Type a few into a task's tag field and they appear here.</p></div>
            @else
                @foreach ($tags as $tag)
                    <div class="org-item">
                        <span class="pill">#{{ $tag->name }}</span>
                        <span class="org-count">{{ $tag->tasks_count }} {{ Str::plural('task', $tag->tasks_count) }}</span>
                        <form method="POST" action="{{ route('tags.destroy', $tag) }}" data-confirm="Delete the tag “{{ $tag->name }}”?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="icon-btn" aria-label="Delete tag" style="border-color:transparent">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M6 6l1 14h10l1-14"/></svg>
                            </button>
                        </form>
                    </div>
                @endforeach
            @endif
        </section>
    </div>
@endsection
