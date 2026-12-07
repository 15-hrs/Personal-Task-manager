<div class="modal" id="task-modal" role="dialog" aria-modal="true" aria-labelledby="task-modal-title">
    <div class="modal-backdrop"></div>
    <div class="modal-panel">
        <div class="modal-head">
            <h3 id="task-modal-title">New task</h3>
            <button type="button" class="close-x" data-modal-close aria-label="Close">×</button>
        </div>

        <form method="POST" action="<?php echo e(route('tasks.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="modal-body">
                <?php echo $__env->make('partials.task-fields', ['task' => null, 'categories' => $sidebarCategories ?? collect()], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary">Add task</button>
            </div>
        </form>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\codes\Task manager\resources\views/partials/task-modal.blade.php ENDPATH**/ ?>