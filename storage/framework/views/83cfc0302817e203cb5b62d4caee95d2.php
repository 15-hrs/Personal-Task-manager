<?php $__env->startSection('title', 'Calendar'); ?>
<?php $__env->startSection('heading', 'Calendar'); ?>
<?php $__env->startSection('subheading', $month->format('F Y')); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head">
        <div>
            <h2><?php echo e($month->format('F Y')); ?></h2>
            <p class="lede">Click any day to add a task with that due date. Tasks are colour-coded by category.</p>
        </div>
        <div class="cal-head" style="margin:0">
            <a href="<?php echo e(route('calendar', ['month' => $prev])); ?>" class="icon-btn" aria-label="Previous month">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
            </a>
            <a href="<?php echo e(route('calendar')); ?>" class="btn btn-sm">Today</a>
            <a href="<?php echo e(route('calendar', ['month' => $next])); ?>" class="icon-btn" aria-label="Next month">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
            </a>
        </div>
    </div>

    <div class="cal-grid" role="grid" aria-label="Month view">
        <?php $__currentLoopData = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="cal-dow" role="columnheader"><?php echo e($day); ?></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php $__currentLoopData = $weeks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $week): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $__currentLoopData = $week; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $key = $day->toDateString();
                    $dayTasks = $tasks->get($key, collect());
                ?>
                <button type="button"
                        class="cal-day <?php echo e($day->month !== $month->month ? 'is-outside' : ''); ?> <?php echo e($day->isToday() ? 'is-today' : ''); ?>"
                        data-modal-open="task-modal"
                        data-date="<?php echo e($key); ?>"
                        aria-label="Add a task on <?php echo e($day->format('F j, Y')); ?>">
                    <span class="cal-date"><?php echo e($day->day); ?></span>

                    <?php $__currentLoopData = $dayTasks->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="cal-chip <?php echo e($task->status === 'completed' ? 'is-done' : ''); ?>"
                              style="--chip: <?php echo e($task->category->color ?? 'var(--accent)'); ?>">
                            <?php echo e($task->title); ?>

                        </span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <?php if($dayTasks->count() > 3): ?>
                        <span class="cal-more">+<?php echo e($dayTasks->count() - 3); ?> more</span>
                    <?php endif; ?>
                </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <section class="card" style="margin-top:16px">
        <div class="card-head">
            <h3>No due date</h3>
            <span class="hint"><?php echo e($unscheduled->count()); ?> shown</span>
        </div>

        <?php if($unscheduled->isEmpty()): ?>
            <div class="empty"><p>Every open task has a date. Nice.</p></div>
        <?php else: ?>
            <div class="task-list">
                <?php $__currentLoopData = $unscheduled; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="task priority-<?php echo e($task->priority); ?>">
                        <div class="task-body">
                            <a href="<?php echo e(route('tasks.edit', $task)); ?>" class="task-title"><?php echo e($task->title); ?></a>
                            <div class="task-meta">
                                <span class="pill"><?php echo e($task->priority_label); ?></span>
                                <?php if($task->category): ?>
                                    <span class="pill">
                                        <span class="swatch" style="--tone: <?php echo e($task->category->color); ?>"></span>
                                        <?php echo e($task->category->name); ?>

                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\codes\Task manager\resources\views/calendar/index.blade.php ENDPATH**/ ?>