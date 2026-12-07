<?php $__env->startSection('title', 'Edit task'); ?>
<?php $__env->startSection('heading', 'Edit task'); ?>
<?php $__env->startSection('subheading', $task->category?->name ?? 'Uncategorised'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head">
        <div>
            <h2><?php echo e($task->title); ?></h2>
            <p class="lede">
                Created <?php echo e($task->created_at->format('M j, Y')); ?>

                <?php if($task->completed_at): ?> · finished <?php echo e($task->completed_at->diffForHumans()); ?><?php endif; ?>
            </p>
        </div>
        <a href="<?php echo e(route('tasks.index')); ?>" class="btn btn-sm">Back to tasks</a>
    </div>

    <div class="stack" style="gap:16px">
        <section class="card">
            <form method="POST" action="<?php echo e(route('tasks.update', $task)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <?php echo $__env->make('partials.task-fields', ['task' => $task, 'categories' => $categories], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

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
                    <span><?php echo e($task->status_label); ?></span>
                </div>
                <div class="priority-row" style="grid-template-columns: 130px 1fr">
                    <span class="hint">Priority</span>
                    <span><?php echo e($task->priority_label); ?></span>
                </div>
                <div class="priority-row" style="grid-template-columns: 130px 1fr">
                    <span class="hint">Repeats</span>
                    <span><?php echo e($task->recurrence_label ?? 'No'); ?></span>
                </div>
                <div class="priority-row" style="grid-template-columns: 130px 1fr">
                    <span class="hint">Last updated</span>
                    <span><?php echo e($task->updated_at->diffForHumans()); ?></span>
                </div>
            </div>

            <div style="display:flex;gap:8px;margin-top:18px;flex-wrap:wrap">
                <form method="POST" action="<?php echo e(route('tasks.toggle', $task)); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>
                    <button type="submit" class="btn btn-sm">
                        <?php echo e($task->status === 'completed' ? 'Reopen task' : 'Mark as done'); ?>

                    </button>
                </form>

                <form method="POST" action="<?php echo e(route('tasks.destroy', $task)); ?>" data-confirm="Delete “<?php echo e($task->title); ?>”?">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger btn-sm">Delete task</button>
                </form>
            </div>
        </section>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\codes\Task manager\resources\views/tasks/edit.blade.php ENDPATH**/ ?>