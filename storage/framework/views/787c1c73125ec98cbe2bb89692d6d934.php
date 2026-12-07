<?php $__env->startSection('title', 'Settings'); ?>
<?php $__env->startSection('heading', 'Settings'); ?>
<?php $__env->startSection('subheading', 'Profile, appearance and reminders'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head">
        <div>
            <h2>Make it yours</h2>
            <p class="lede">Your tasks, categories and tags are private to this account.</p>
        </div>
    </div>

    <form method="POST" action="<?php echo e(route('settings.update')); ?>" class="stack" style="gap:16px;max-width:720px">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PATCH'); ?>

        <section class="card">
            <div class="card-head"><h3>Profile</h3></div>
            <div class="form-grid">
                <div class="field">
                    <label for="name">Name</label>
                    <input id="name" class="input" type="text" name="name" value="<?php echo e(old('name', $user->name)); ?>" required maxlength="80">
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" class="input" type="email" name="email" value="<?php echo e(old('email', $user->email)); ?>" required>
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-head"><h3>Appearance</h3></div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                <label class="stat" style="cursor:pointer;padding:14px">
                    <span style="display:flex;align-items:center;gap:8px;font-weight:600">
                        <input type="radio" name="theme" value="light" <?php if($user->theme !== 'dark'): echo 'checked'; endif; ?> style="accent-color:var(--accent)">
                        Light
                    </span>
                    <span class="stat-foot" style="margin-top:6px">Warm paper, marigold sidebar.</span>
                </label>
                <label class="stat" style="cursor:pointer;padding:14px">
                    <span style="display:flex;align-items:center;gap:8px;font-weight:600">
                        <input type="radio" name="theme" value="dark" <?php if($user->theme === 'dark'): echo 'checked'; endif; ?> style="accent-color:var(--accent)">
                        Dark
                    </span>
                    <span class="stat-foot" style="margin-top:6px">Low light, same accent.</span>
                </label>
            </div>
        </section>

        <section class="card">
            <div class="card-head"><h3>Reminders</h3></div>
            <label class="check">
                <input type="checkbox" name="reminders_enabled" value="1" <?php if($user->reminders_enabled): echo 'checked'; endif; ?>>
                Show due reminders in the notification bell
            </label>
            <p class="hint" style="margin-top:8px">
                Reminders are collected every minute by the scheduler. Run <code>php artisan schedule:work</code> while developing.
            </p>
        </section>

        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <button type="submit" class="btn btn-primary">Save settings</button>
            <a href="<?php echo e(route('export.excel')); ?>" class="btn">Download my tasks (.xlsx)</a>
            <a href="<?php echo e(route('export.pdf')); ?>" class="btn">Download PDF</a>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\codes\Task manager\resources\views/settings.blade.php ENDPATH**/ ?>