<?php
    $task = $task ?? null;
    $categories = $categories ?? collect();
    $due = old('due_date', $task?->due_at?->format('Y-m-d'));
    $dueTime = old('due_time', $task?->all_day === false ? $task?->due_at?->format('H:i') : '');
    $allDay = old('all_day', $task?->all_day ?? true);
    $remind = old('remind_at', $task?->remind_at?->format('Y-m-d\TH:i'));
    $tagValue = old('tags', $task?->tags->pluck('name')->implode(', '));
    $subtaskValues = old('subtasks', $task?->subtasks->pluck('title')->all() ?? []);
    $subtaskValues = count($subtaskValues) ? $subtaskValues : [''];
?>

<div class="form-grid" data-task-fields>
    <div class="field span-2">
        <label for="title">Task</label>
        <input id="title" class="input" type="text" name="title" required maxlength="255"
               value="<?php echo e(old('title', $task?->title)); ?>" placeholder="What needs doing?">
    </div>

    <div class="field span-2">
        <label for="description">Notes</label>
        <textarea id="description" class="textarea" name="description" rows="3" maxlength="2000"
                  placeholder="Context, links, anything worth remembering"><?php echo e(old('description', $task?->description)); ?></textarea>
    </div>

    <div class="field">
        <label for="due_date">Due date</label>
        <input id="due_date" class="input" type="date" name="due_date" value="<?php echo e($due); ?>">
    </div>

    <div class="field">
        <label for="due_time">Time</label>
        <input id="due_time" class="input" type="time" name="due_time" value="<?php echo e($dueTime); ?>" <?php if($allDay): echo 'disabled'; endif; ?>>
        <label class="check"><input type="checkbox" name="all_day" value="1" <?php if($allDay): echo 'checked'; endif; ?> data-all-day> All day</label>
    </div>

    <div class="field">
        <label for="priority">Priority</label>
        <select id="priority" class="select" name="priority">
            <?php $__currentLoopData = \App\Models\Task::PRIORITIES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($value); ?>" <?php if(old('priority', $task?->priority ?? 'medium') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    <div class="field">
        <label for="status">Status</label>
        <select id="status" class="select" name="status">
            <?php $__currentLoopData = \App\Models\Task::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($value); ?>" <?php if(old('status', $task?->status ?? 'pending') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    <div class="field">
        <label for="category_id">Category</label>
        <select id="category_id" class="select" name="category_id">
            <option value="">No category</option>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($category->id); ?>" <?php if((string) old('category_id', $task?->category_id) === (string) $category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    <div class="field">
        <label for="tags">Tags</label>
        <input id="tags" class="input" type="text" name="tags" value="<?php echo e($tagValue); ?>" placeholder="design, client, quick">
        <span class="hint">Separate with commas. New tags are created automatically.</span>
    </div>

    <div class="field">
        <label for="recurrence">Repeat</label>
        <select id="recurrence" class="select" name="recurrence" data-recurrence>
            <option value="">Doesn't repeat</option>
            <?php $__currentLoopData = \App\Models\Task::RECURRENCES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($value); ?>" <?php if(old('recurrence', $task?->recurrence) === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    <div class="field" data-recurrence-extra <?php if(! old('recurrence', $task?->recurrence)): ?> hidden <?php endif; ?>>
        <label for="recurrence_until">Repeat until</label>
        <input id="recurrence_until" class="input" type="date" name="recurrence_until"
               value="<?php echo e(old('recurrence_until', $task?->recurrence_until?->format('Y-m-d'))); ?>">
        <span class="hint">Leave blank to repeat indefinitely.</span>
    </div>

    <div class="field span-2">
        <label for="remind_at">Reminder</label>
        <input id="remind_at" class="input" type="datetime-local" name="remind_at" value="<?php echo e($remind); ?>">
        <span class="hint">Reminders appear in the bell menu when they come due.</span>
    </div>

    <div class="field span-2">
        <span class="field-label">Checklist</span>
        <div class="stack" style="gap:6px" data-subtask-rows>
            <?php $__currentLoopData = $subtaskValues; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subtask): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <input class="input" type="text" name="subtasks[]" maxlength="255" value="<?php echo e($subtask); ?>" placeholder="Add a step">
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <button type="button" class="btn btn-ghost btn-sm" style="align-self:flex-start" data-add-subtask>+ Add step</button>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\codes\Task manager\resources\views/partials/task-fields.blade.php ENDPATH**/ ?>