<?php
    $showSubtasks = $showSubtasks ?? true;
    $done = $task->status === 'completed';
?>

<div class="task priority-<?php echo e($task->priority); ?> <?php echo e($done ? 'is-done' : ''); ?>">
    <form method="POST" action="<?php echo e(route('tasks.toggle', $task)); ?>" class="check-form" data-toggle-task>
        <?php echo csrf_field(); ?>
        <?php echo method_field('PATCH'); ?>
        <button type="submit" class="task-check <?php echo e($done ? 'is-checked' : ''); ?>"
                aria-label="<?php echo e($done ? 'Mark as not done' : 'Mark as done'); ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
        </button>
    </form>

    <div class="task-body">
        <a href="<?php echo e(route('tasks.edit', $task)); ?>" class="task-title"><?php echo e($task->title); ?></a>

        <div class="task-meta">
            <?php if($task->category): ?>
                <span class="pill">
                    <span class="swatch" style="--tone: <?php echo e($task->category->color); ?>"></span>
                    <?php echo e($task->category->name); ?>

                </span>
            <?php endif; ?>

            <?php if($task->due_label): ?>
                <span class="task-due <?php echo e($task->is_overdue ? 'is-overdue' : ($task->is_due_today ? 'is-today' : '')); ?>">
                    <?php echo e($task->due_label); ?>

                </span>
            <?php endif; ?>

            <span class="pill js-status-pill <?php echo e($done ? 'pill-ok' : ($task->status === 'in_progress' ? 'pill-info' : '')); ?>">
                <?php echo e($task->status_label); ?>

            </span>

            <?php if($task->recurrence): ?>
                <span class="pill" title="Repeating task">↻ <?php echo e($task->recurrence_label); ?></span>
            <?php endif; ?>

            <?php $__currentLoopData = $task->tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span class="pill">#<?php echo e($tag->name); ?></span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php if($task->subtask_progress !== null): ?>
                <span class="subtask-progress">
                    <span class="subtask-bar"><span style="width: <?php echo e($task->subtask_progress); ?>%"></span></span>
                    <span class="pct"><?php echo e($task->subtask_progress); ?>%</span>
                </span>
            <?php endif; ?>
        </div>

        <?php if($showSubtasks && $task->subtasks->isNotEmpty()): ?>
            <div class="subtasks">
                <?php $__currentLoopData = $task->subtasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subtask): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="subtask <?php echo e($subtask->is_done ? 'is-done' : ''); ?>">
                        <button type="button" class="subtask-check <?php echo e($subtask->is_done ? 'is-checked' : ''); ?>"
                                data-subtask-toggle="<?php echo e(route('subtasks.toggle', $subtask)); ?>"
                                aria-label="<?php echo e($subtask->is_done ? 'Reopen step' : 'Complete step'); ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
                        </button>
                        <span><?php echo e($subtask->title); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="task-actions">
        <a href="<?php echo e(route('tasks.edit', $task)); ?>" class="icon-btn" aria-label="Edit task">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
        </a>
        <form method="POST" action="<?php echo e(route('tasks.destroy', $task)); ?>" data-confirm="Delete “<?php echo e($task->title); ?>”?">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="submit" class="icon-btn" aria-label="Delete task">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M6 6l1 14h10l1-14"/></svg>
            </button>
        </form>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\codes\Task manager\resources\views/partials/task-item.blade.php ENDPATH**/ ?>