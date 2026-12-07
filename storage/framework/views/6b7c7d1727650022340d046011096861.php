<?php $__env->startSection('title', 'Organize'); ?>
<?php $__env->startSection('heading', 'Organize'); ?>
<?php $__env->startSection('subheading', 'Categories and tags'); ?>

<?php $__env->startSection('content'); ?>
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
                <span class="hint"><?php echo e($categories->count()); ?></span>
            </div>

            <form method="POST" action="<?php echo e(route('categories.store')); ?>" style="display:flex;gap:8px;align-items:flex-end;margin-bottom:14px">
                <?php echo csrf_field(); ?>
                <div class="field" style="flex:1">
                    <label for="category-name">New category</label>
                    <input id="category-name" class="input" type="text" name="name" required maxlength="60" placeholder="e.g. Client work">
                </div>
                <input class="color-input" type="color" name="color" value="#f5c518" aria-label="Category colour">
                <button type="submit" class="btn btn-sm">Add</button>
            </form>

            <?php if($categories->isEmpty()): ?>
                <div class="empty"><p>No categories yet. Add one above.</p></div>
            <?php else: ?>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="org-item">
                        <form method="POST" action="<?php echo e(route('categories.update', $category)); ?>" style="display:flex;align-items:center;gap:6px;flex:1;min-width:0">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>
                            <input class="color-input" type="color" name="color" value="<?php echo e($category->color); ?>" aria-label="Colour for <?php echo e($category->name); ?>">
                            <input class="input" type="text" name="name" value="<?php echo e($category->name); ?>" required maxlength="60"
                                   style="border-color:transparent;background:transparent;padding-left:4px;font-weight:500">
                            <button type="submit" class="btn btn-ghost btn-sm">Save</button>
                        </form>

                        <span class="org-count"><?php echo e($category->open_count); ?> open</span>

                        <form method="POST" action="<?php echo e(route('categories.destroy', $category)); ?>" data-confirm="Remove “<?php echo e($category->name); ?>”? Tasks stay, they just lose the category.">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="icon-btn" aria-label="Delete category" style="border-color:transparent">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M6 6l1 14h10l1-14"/></svg>
                            </button>
                        </form>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </section>

        <section class="card">
            <div class="card-head">
                <h3>Tags</h3>
                <span class="hint"><?php echo e($tags->count()); ?></span>
            </div>

            <form method="POST" action="<?php echo e(route('tags.store')); ?>" style="display:flex;gap:8px;align-items:flex-end;margin-bottom:14px">
                <?php echo csrf_field(); ?>
                <div class="field" style="flex:1">
                    <label for="tag-name">New tag</label>
                    <input id="tag-name" class="input" type="text" name="name" required maxlength="40" placeholder="e.g. deep-work">
                </div>
                <button type="submit" class="btn btn-sm">Add</button>
            </form>

            <?php if($tags->isEmpty()): ?>
                <div class="empty"><p>No tags yet. Type a few into a task's tag field and they appear here.</p></div>
            <?php else: ?>
                <?php $__currentLoopData = $tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="org-item">
                        <span class="pill">#<?php echo e($tag->name); ?></span>
                        <span class="org-count"><?php echo e($tag->tasks_count); ?> <?php echo e(Str::plural('task', $tag->tasks_count)); ?></span>
                        <form method="POST" action="<?php echo e(route('tags.destroy', $tag)); ?>" data-confirm="Delete the tag “<?php echo e($tag->name); ?>”?">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="icon-btn" aria-label="Delete tag" style="border-color:transparent">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M6 6l1 14h10l1-14"/></svg>
                            </button>
                        </form>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </section>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\codes\Task manager\resources\views/organize.blade.php ENDPATH**/ ?>