<?php $__env->startSection('title', 'Tasks'); ?>
<?php $__env->startSection('heading', 'Tasks'); ?>
<?php $__env->startSection('subheading', $counts['active'].' open · '.$counts['all'].' total'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $currentView = $filters['view'] ?? null;
        $currentStatus = $filters['status'] ?? null;
        $tabs = [
            ['key' => 'all', 'label' => 'All', 'count' => $counts['all'], 'params' => []],
            ['key' => 'active', 'label' => 'Open', 'count' => $counts['active'], 'params' => ['status' => 'active']],
            ['key' => 'today', 'label' => 'Today', 'count' => $counts['today'], 'params' => ['view' => 'today']],
            ['key' => 'upcoming', 'label' => 'Upcoming', 'count' => $counts['upcoming'], 'params' => ['view' => 'upcoming']],
            ['key' => 'overdue', 'label' => 'Overdue', 'count' => $counts['overdue'], 'params' => ['view' => 'overdue']],
            ['key' => 'completed', 'label' => 'Done', 'count' => $counts['completed'], 'params' => ['status' => 'completed']],
        ];
        $activeTab = $currentView ?? $currentStatus ?? 'all';
        if ($activeTab === 'active') {
            $activeTab = 'active';
        }
        $query = request()->query();
    ?>

    <div class="page-head">
        <div>
            <h2>Everything in one list</h2>
            <p class="lede">Filter by status, priority, category or tag. Click a task name to edit it.</p>
        </div>
        <div class="dropdown">
            <button type="button" class="btn btn-sm" data-dropdown="export-panel">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="M7 10l5 5 5-5"/><path d="M12 15V3"/></svg>
                Export
            </button>
            <div class="dropdown-panel" id="export-panel">
                <a class="dropdown-item" href="<?php echo e(route('export.pdf', $query)); ?>">PDF · printable list</a>
                <a class="dropdown-item" href="<?php echo e(route('export.excel', $query)); ?>">Excel · .xlsx workbook</a>
                <a class="dropdown-item" href="<?php echo e(route('export.csv', $query)); ?>">CSV · plain text</a>
            </div>
        </div>
    </div>

    <nav class="tabs" aria-label="Task views">
        <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('tasks.index', $tab['params'])); ?>"
               class="tab <?php echo e($activeTab === $tab['key'] ? 'is-active' : ''); ?>">
                <?php echo e($tab['label']); ?><span class="n"><?php echo e($tab['count']); ?></span>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>

    <form method="GET" action="<?php echo e(route('tasks.index')); ?>" class="toolbar">
        <?php if($filters['view'] ?? null): ?>
            <input type="hidden" name="view" value="<?php echo e($filters['view']); ?>">
        <?php endif; ?>

        <div class="grow">
            <input class="input" type="search" name="q" value="<?php echo e($filters['q'] ?? ''); ?>"
                   placeholder="Search titles, notes, tags…" aria-label="Search tasks" data-live-search>
        </div>

        <select class="select" name="status" aria-label="Status" data-auto-submit style="width:auto">
            <option value="">Any status</option>
            <option value="active" <?php if(($filters['status'] ?? '') === 'active'): echo 'selected'; endif; ?>>Open</option>
            <?php $__currentLoopData = \App\Models\Task::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($value); ?>" <?php if(($filters['status'] ?? '') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        <select class="select" name="priority" aria-label="Priority" data-auto-submit style="width:auto">
            <option value="">Any priority</option>
            <?php $__currentLoopData = \App\Models\Task::PRIORITIES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($value); ?>" <?php if(($filters['priority'] ?? '') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        <select class="select" name="category" aria-label="Category" data-auto-submit style="width:auto">
            <option value="">Any category</option>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($category->id); ?>" <?php if((string) ($filters['category'] ?? '') === (string) $category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        <select class="select" name="tag" aria-label="Tag" data-auto-submit style="width:auto">
            <option value="">Any tag</option>
            <?php $__currentLoopData = $tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($tag->id); ?>" <?php if((string) ($filters['tag'] ?? '') === (string) $tag->id): echo 'selected'; endif; ?>><?php echo e($tag->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        <select class="select" name="sort" aria-label="Sort" data-auto-submit style="width:auto">
            <option value="">Smart order</option>
            <option value="due" <?php if(($filters['sort'] ?? '') === 'due'): echo 'selected'; endif; ?>>Due date</option>
            <option value="priority" <?php if(($filters['sort'] ?? '') === 'priority'): echo 'selected'; endif; ?>>Priority</option>
            <option value="created" <?php if(($filters['sort'] ?? '') === 'created'): echo 'selected'; endif; ?>>Newest</option>
            <option value="oldest" <?php if(($filters['sort'] ?? '') === 'oldest'): echo 'selected'; endif; ?>>Oldest</option>
            <option value="alpha" <?php if(($filters['sort'] ?? '') === 'alpha'): echo 'selected'; endif; ?>>A–Z</option>
        </select>

        <button type="submit" class="btn btn-sm">Apply</button>
        <?php if(count(array_filter($filters))): ?>
            <a href="<?php echo e(route('tasks.index')); ?>" class="btn btn-ghost btn-sm">Reset</a>
        <?php endif; ?>
    </form>

    <section class="card" style="padding: 6px 18px">
        <?php if($tasks->isEmpty()): ?>
            <div class="empty">
                <span class="glyph">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                </span>
                <h4><?php echo e(count(array_filter($filters)) ? 'No tasks match those filters' : 'Your list is empty'); ?></h4>
                <p><?php echo e(count(array_filter($filters)) ? 'Try clearing a filter or searching for something else.' : 'Add the first task and the dashboard will start filling in.'); ?></p>
                <?php if(count(array_filter($filters))): ?>
                    <a href="<?php echo e(route('tasks.index')); ?>" class="btn btn-sm">Clear filters</a>
                <?php else: ?>
                    <button type="button" class="btn btn-primary btn-sm" data-modal-open="task-modal">Add a task</button>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="task-list">
                <?php $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php echo $__env->make('partials.task-item', ['task' => $task], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </section>

    <?php if($tasks->hasPages()): ?>
        <nav class="pager" aria-label="Pagination">
            <span>Showing <?php echo e($tasks->firstItem()); ?>–<?php echo e($tasks->lastItem()); ?> of <?php echo e($tasks->total()); ?></span>
            <div class="pager-links">
                <?php if($tasks->onFirstPage()): ?>
                    <span aria-disabled="true">‹</span>
                <?php else: ?>
                    <a href="<?php echo e($tasks->previousPageUrl()); ?>" aria-label="Previous page">‹</a>
                <?php endif; ?>

                <?php $__currentLoopData = $tasks->getUrlRange(max(1, $tasks->currentPage() - 2), min($tasks->lastPage(), $tasks->currentPage() + 2)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($page === $tasks->currentPage()): ?>
                        <span class="is-current" aria-current="page"><?php echo e($page); ?></span>
                    <?php else: ?>
                        <a href="<?php echo e($url); ?>"><?php echo e($page); ?></a>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php if($tasks->hasMorePages()): ?>
                    <a href="<?php echo e($tasks->nextPageUrl()); ?>" aria-label="Next page">›</a>
                <?php else: ?>
                    <span aria-disabled="true">›</span>
                <?php endif; ?>
            </div>
        </nav>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\codes\Task manager\resources\views/tasks/index.blade.php ENDPATH**/ ?>