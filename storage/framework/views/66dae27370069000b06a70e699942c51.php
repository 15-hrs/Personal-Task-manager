<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="theme-light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in · <?php echo e(config('app.name', 'Task Manager')); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script src="<?php echo e(asset('js/brand-intro-init.js')); ?>"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>
    <div class="auth">
        <aside class="auth-art">
            <a href="<?php echo e(url('/')); ?>" class="brand">
                <span class="brand-mark" data-brand-target>IVM</span>
            </a>

            <div>
                <p class="auth-quote">A short list you actually finish beats a long one you keep rewriting.</p>

                <div class="auth-demo" aria-hidden="true">
                    <div class="auth-demo-row">
                        <span class="auth-check is-done">✓</span>
                        <span>Send the signed contract</span>
                        <span class="tag">Done</span>
                    </div>
                    <div class="auth-demo-row">
                        <span class="auth-check"></span>
                        <span>Ship the pricing page copy</span>
                        <span class="tag hot">Today</span>
                    </div>
                    <div class="auth-demo-row">
                        <span class="auth-check"></span>
                        <span>Weekly review and inbox zero</span>
                        <span class="tag">Fri</span>
                    </div>
                </div>
            </div>

            <p class="auth-art-foot">
                Tasks, subtasks, repeats and reminders in one place. Print the week or export it to Excel when someone asks for a status update.
            </p>
            <p class="auth-art-foot">
                Designed &amp; built by <strong>IVM.tools</strong>.
            </p>
        </aside>

        <div class="auth-form-wrap">
            <a href="<?php echo e(url('/')); ?>" class="auth-mobile-brand" aria-label="IVM.tools home">
                <span class="brand-mark" data-brand-target>IVM</span>
            </a>
            <form class="auth-form" method="POST" action="<?php echo e(route('login')); ?>">
                <?php echo csrf_field(); ?>

                <div>
                    <h1>Sign in</h1>
                    <p class="sub">Pick up where you left off.</p>
                </div>

                <?php if($errors->any()): ?>
                    <div class="toast toast-error" style="box-shadow:none"><?php echo e($errors->first()); ?></div>
                <?php endif; ?>

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" class="input" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus autocomplete="email">
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" class="input" type="password" name="password" required autocomplete="current-password">
                </div>

                <label class="check">
                    <input type="checkbox" name="remember" value="1"> Keep me signed in
                </label>

                <button type="submit" class="btn btn-primary" style="justify-content:center">Sign in</button>

                <p class="switch">No account yet? <a href="<?php echo e(route('register')); ?>">Create one</a></p>

                <div class="demo-note">
                    Demo account: <strong>demo@taskline.test</strong> · <strong>password</strong>
                </div>
            </form>
        </div>
    </div>
    <?php echo $__env->make('partials.brand-intro', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\codes\Task manager\resources\views/auth/login.blade.php ENDPATH**/ ?>