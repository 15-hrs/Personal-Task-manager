@php
    $task = $task ?? null;
    $categories = $categories ?? collect();
    $due = old('due_date', $task?->due_at?->format('Y-m-d'));
    $dueTime = old('due_time', $task?->all_day === false ? $task?->due_at?->format('H:i') : '');
    $allDay = old('all_day', $task?->all_day ?? true);
    $remind = old('remind_at', $task?->remind_at?->format('Y-m-d\TH:i'));
    $tagValue = old('tags', $task?->tags->pluck('name')->implode(', '));
    $subtaskValues = old('subtasks', $task?->subtasks->pluck('title')->all() ?? []);
    $subtaskValues = count($subtaskValues) ? $subtaskValues : [''];
@endphp

<div class="form-grid" data-task-fields>
    <div class="field span-2">
        <label for="title">Task</label>
        <input id="title" class="input" type="text" name="title" required maxlength="255"
               value="{{ old('title', $task?->title) }}" placeholder="What needs doing?">
    </div>

    <div class="field span-2">
        <label for="description">Notes</label>
        <textarea id="description" class="textarea" name="description" rows="3" maxlength="2000"
                  placeholder="Context, links, anything worth remembering">{{ old('description', $task?->description) }}</textarea>
    </div>

    <div class="field">
        <label for="due_date">Due date</label>
        <input id="due_date" class="input" type="date" name="due_date" value="{{ $due }}">
    </div>

    <div class="field">
        <label for="due_time">Time</label>
        <input id="due_time" class="input" type="time" name="due_time" value="{{ $dueTime }}" @disabled($allDay)>
        <label class="check"><input type="checkbox" name="all_day" value="1" @checked($allDay) data-all-day> All day</label>
    </div>

    <div class="field">
        <label for="priority">Priority</label>
        <select id="priority" class="select" name="priority">
            @foreach (\App\Models\Task::PRIORITIES as $value => $label)
                <option value="{{ $value }}" @selected(old('priority', $task?->priority ?? 'medium') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label for="status">Status</label>
        <select id="status" class="select" name="status">
            @foreach (\App\Models\Task::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $task?->status ?? 'pending') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label for="category_id">Category</label>
        <select id="category_id" class="select" name="category_id">
            <option value="">No category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $task?->category_id) === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label for="tags">Tags</label>
        <input id="tags" class="input" type="text" name="tags" value="{{ $tagValue }}" placeholder="design, client, quick">
        <span class="hint">Separate with commas. New tags are created automatically.</span>
    </div>

    <div class="field">
        <label for="recurrence">Repeat</label>
        <select id="recurrence" class="select" name="recurrence" data-recurrence>
            <option value="">Doesn't repeat</option>
            @foreach (\App\Models\Task::RECURRENCES as $value => $label)
                <option value="{{ $value }}" @selected(old('recurrence', $task?->recurrence) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="field" data-recurrence-extra @if (! old('recurrence', $task?->recurrence)) hidden @endif>
        <label for="recurrence_until">Repeat until</label>
        <input id="recurrence_until" class="input" type="date" name="recurrence_until"
               value="{{ old('recurrence_until', $task?->recurrence_until?->format('Y-m-d')) }}">
        <span class="hint">Leave blank to repeat indefinitely.</span>
    </div>

    <div class="field span-2">
        <label for="remind_at">Reminder</label>
        <input id="remind_at" class="input" type="datetime-local" name="remind_at" value="{{ $remind }}">
        <span class="hint">Reminders appear in the bell menu when they come due.</span>
    </div>

    <div class="field span-2">
        <span class="field-label">Checklist</span>
        <div class="stack" style="gap:6px" data-subtask-rows>
            @foreach ($subtaskValues as $subtask)
                <input class="input" type="text" name="subtasks[]" maxlength="255" value="{{ $subtask }}" placeholder="Add a step">
            @endforeach
        </div>
        <button type="button" class="btn btn-ghost btn-sm" style="align-self:flex-start" data-add-subtask>+ Add step</button>
    </div>
</div>
