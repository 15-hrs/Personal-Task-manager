<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('heading', 'Dashboard'); ?>
<?php $__env->startSection('subheading', now()->format('l, F j')); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
        $firstName = explode(' ', trim(auth()->user()->name))[0];
        $ringCircumference = 2 * M_PI * 46;
        $ringOffset = $ringCircumference - ($ringCircumference * $summary['today_progress'] / 100);
        $peak = max(1, $series->max('count'));
    ?>

    <div class="page-head">
        <div>
            <h2><?php echo e($greeting); ?>, <?php echo e($firstName); ?>.</h2>
            <p class="lede">
                <?php if($summary['due_today'] > 0): ?>
                    <?php echo e($summary['due_today']); ?> <?php echo e(Str::plural('task', $summary['due_today'])); ?> on today's list,
                    <?php echo e($summary['overdue']); ?> overdue.
                <?php elseif($summary['open'] > 0): ?>
                    Nothing due today. <?php echo e($summary['open']); ?> open <?php echo e(Str::plural('task', $summary['open'])); ?> in the queue.
                <?php else: ?>
                    The board is clear. Add something when you're ready.
                <?php endif; ?>
            </p>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <a href="<?php echo e(route('export.pdf')); ?>" class="btn btn-sm">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
                PDF
            </a>
            <a href="<?php echo e(route('export.excel')); ?>" class="btn btn-sm">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M3 15h18M9 3v18M15 3v18"/></svg>
                Excel
            </a>
        </div>
    </div>

    <section class="stat-row" aria-label="Key numbers">
        <article class="stat tone-accent">
            <span class="stat-label">Due today</span>
            <span class="stat-value"><?php echo e($summary['due_today']); ?></span>
            <span class="stat-foot"><?php echo e($summary['completed_today']); ?> finished already</span>
        </article>
        <article class="stat tone-danger">
            <span class="stat-label">Overdue</span>
            <span class="stat-value"><?php echo e($summary['overdue']); ?></span>
            <span class="stat-foot"><?php echo e($summary['overdue'] ? 'Needs attention' : 'All caught up'); ?></span>
        </article>
        <article class="stat tone-info">
            <span class="stat-label">In progress</span>
            <span class="stat-value"><?php echo e($summary['in_progress']); ?></span>
            <span class="stat-foot"><?php echo e($summary['open']); ?> open in total</span>
        </article>
        <article class="stat tone-ok">
            <span class="stat-label">Done this week</span>
            <span class="stat-value"><?php echo e($summary['completed_week']); ?></span>
            <span class="stat-foot"><?php echo e($summary['rate']); ?>% of all tasks complete</span>
        </article>
    </section>

    <div class="dash-grid">
        <div class="stack">
            <section class="card">
                <div class="card-head">
                    <h3>Today</h3>
                    <a href="<?php echo e(route('tasks.index', ['view' => 'today'])); ?>" class="link">View all</a>
                </div>

                <?php if($today->isEmpty()): ?>
                    <div class="empty">
                        <span class="glyph">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                        </span>
                        <h4>Nothing scheduled for today</h4>
                        <p>Pull something forward from Up next, or add a task with today's date.</p>
                    </div>
                <?php else: ?>
                    <div class="task-list">
                        <?php $__currentLoopData = $today; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo $__env->make('partials.task-item', ['task' => $task], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </section>

            <section class="card">
                <div class="card-head">
                    <h3>Up next</h3>
                    <a href="<?php echo e(route('tasks.index', ['view' => 'upcoming'])); ?>" class="link">Next two weeks</a>
                </div>

                <?php if($upcoming->isEmpty()): ?>
                    <div class="empty">
                        <p>No dated tasks in the next seven days.</p>
                    </div>
                <?php else: ?>
                    <div class="task-list">
                        <?php $__currentLoopData = $upcoming; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo $__env->make('partials.task-item', ['task' => $task, 'showSubtasks' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </section>

            <?php if($overdue->isNotEmpty()): ?>
                <section class="card">
                    <div class="card-head">
                        <h3>Overdue</h3>
                        <a href="<?php echo e(route('tasks.index', ['view' => 'overdue'])); ?>" class="link">Reschedule</a>
                    </div>
                    <div class="task-list">
                        <?php $__currentLoopData = $overdue; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo $__env->make('partials.task-item', ['task' => $task, 'showSubtasks' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </section>
            <?php endif; ?>
        </div>

        <div class="stack">
            <section class="card ring-card">
                <div class="ring">
                    <svg viewBox="0 0 108 108" aria-hidden="true">
                        <circle class="ring-track" cx="54" cy="54" r="46" fill="none" stroke-width="8"/>
                        <circle class="ring-value" cx="54" cy="54" r="46" fill="none" stroke-width="8"
                                stroke-dasharray="<?php echo e(round($ringCircumference, 2)); ?>"
                                stroke-dashoffset="<?php echo e(round($ringOffset, 2)); ?>"/>
                    </svg>
                    <div class="ring-center">
                        <strong><?php echo e($summary['today_progress']); ?>%</strong>
                        <span>today</span>
                    </div>
                </div>
                <div class="ring-copy">
                    <h3>Today's pace</h3>
                    <p>
                        <?php echo e($summary['completed_today']); ?> done, <?php echo e($summary['due_today']); ?> still due today.
                        Overall completion sits at <?php echo e($summary['rate']); ?>%.
                    </p>
                </div>
            </section>

            <section class="card">
                <div class="card-head">
                    <h3>Last seven days</h3>
                    <span class="hint"><?php echo e($summary['completed_week']); ?> completed</span>
                </div>
                <div class="chart" role="img" aria-label="Tasks completed per day over the last week">
                    <?php $__currentLoopData = $series; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="chart-col <?php echo e($day['date']->isToday() ? 'is-today' : ''); ?>">
                            <span class="chart-count"><?php echo e($day['count']); ?></span>
                            <div class="chart-bar" style="height: <?php echo e(max(4, (int) round($day['count'] / $peak * 84))); ?>px"></div>
                            <span class="chart-day"><?php echo e($day['label']); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>

            <section class="card">
                <div class="card-head"><h3>Open by priority</h3></div>
                <div class="priority-list">
                    <?php $__currentLoopData = $priorities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $priority): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="priority-row priority-<?php echo e($priority['key']); ?>">
                            <span><?php echo e($priority['label']); ?></span>
                            <span class="priority-track">
                                <span class="priority-fill" style="width: <?php echo e($priority['share']); ?>%"></span>
                            </span>
                            <span class="count"><?php echo e($priority['count']); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>

            <section class="card">
                <div class="card-head">
                    <h3>Categories</h3>
                    <a href="<?php echo e(route('organize')); ?>" class="link">Manage</a>
                </div>

                <?php if($categories->isEmpty()): ?>
                    <div class="empty"><p>No categories yet. Group tasks from Organize.</p></div>
                <?php else: ?>
                    <div class="priority-list">
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('tasks.index', ['category' => $category->id])); ?>" class="org-item">
                                <span class="swatch-lg" style="background: <?php echo e($category->color); ?>"></span>
                                <span class="org-name"><?php echo e($category->name); ?></span>
                                <span class="org-count"><?php echo e($category->open_count); ?> open</span>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </section>

            <?php if($recentlyDone->isNotEmpty()): ?>
                <section class="card">
                    <div class="card-head">
                        <h3>Recently finished</h3>
                        <a href="<?php echo e(route('tasks.index', ['status' => 'completed'])); ?>" class="link">History</a>
                    </div>
                    <div class="task-list">
                        <?php $__currentLoopData = $recentlyDone; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="task is-done priority-<?php echo e($task->priority); ?>">
                                <div class="task-body">
                                    <span class="task-title"><?php echo e($task->title); ?></span>
                                    <div class="task-meta">
                                        <span><?php echo e($task->completed_at?->diffForHumans()); ?></span>
                                        <?php if($task->category): ?>
                                            <span class="meta-dot"></span>
                                            <span><?php echo e($task->category->name); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </section>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\codes\Task manager\resources\views/dashboard.blade.php ENDPATH**/ ?>