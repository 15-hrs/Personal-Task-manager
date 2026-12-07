<?php $__env->startSection('title', 'Notifications'); ?>
<?php $__env->startSection('heading', 'Notifications'); ?>
<?php $__env->startSection('subheading', 'Reminders and updates'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head">
        <div>
            <h2>What happened</h2>
            <p class="lede">Reminders land here when their time arrives.</p>
        </div>
        <?php if($notifications->whereNull('read_at')->count() > 0): ?>
            <form method="POST" action="<?php echo e(route('notifications.read-all')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-sm">Mark all read</button>
            </form>
        <?php endif; ?>
    </div>

    <section class="card" style="padding: 6px 18px">
        <?php if($notifications->isEmpty()): ?>
            <div class="empty">
                <span class="glyph">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 1 0-12 0c0 6-2 7-2 7h16s-2-1-2-7"/><path d="M10.3 20a2 2 0 0 0 3.4 0"/></svg>
                </span>
                <h4>Nothing here yet</h4>
                <p>Add a reminder to a task and it will show up at the right time.</p>
            </div>
        <?php else: ?>
            <div class="task-list">
                <?php $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="task <?php echo e($notification->read_at ? '' : 'priority-medium'); ?>">
                        <div class="task-body">
                            <span class="task-title"><?php echo e($notification->title); ?></span>
                            <div class="task-meta">
                                <span><?php echo e($notification->created_at->diffForHumans()); ?></span>
                                <?php if($notification->body): ?>
                                    <span class="meta-dot"></span>
                                    <span><?php echo e($notification->body); ?></span>
                                <?php endif; ?>
                                <?php if (! ($notification->read_at)): ?>
                                    <span class="pill pill-accent">New</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if (! ($notification->read_at)): ?>
                            <form method="POST" action="<?php echo e(route('notifications.read', $notification)); ?>">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <button type="submit" class="btn btn-ghost btn-sm">Mark read</button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </section>

    <?php if($notifications->hasPages()): ?>
        <div class="pager">
            <span>Page <?php echo e($notifications->currentPage()); ?> of <?php echo e($notifications->lastPage()); ?></span>
            <div class="pager-links">
                <?php if(! $notifications->onFirstPage()): ?>
                    <a href="<?php echo e($notifications->previousPageUrl()); ?>">‹</a>
                <?php endif; ?>
                <?php if($notifications->hasMorePages()): ?>
                    <a href="<?php echo e($notifications->nextPageUrl()); ?>">›</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\codes\Task manager\resources\views/notifications.blade.php ENDPATH**/ ?>