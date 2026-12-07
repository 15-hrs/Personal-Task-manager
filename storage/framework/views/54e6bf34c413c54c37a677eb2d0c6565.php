<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="theme-light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create account · <?php echo e(config('app.name', 'Task Manager')); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>
    <div class="auth">
        <aside class="auth-art">
            <a href="<?php echo e(url('/')); ?>" class="brand">
                <span class="brand-mark">IVM</span>
            </a>

            <div>
                <p class="auth-quote">Start with three categories and one honest due date.</p>

                <div class="auth-demo" aria-hidden="true">
                    <div class="auth-demo-row">
                        <span class="auth-check is-done">✓</span>
                        <span>Set up the Work category</span>
                        <span class="tag">Done</span>
                    </div>
                    <div class="auth-demo-row">
                        <span class="auth-check"></span>
                        <span>Add the first three tasks</span>
                        <span class="tag hot">Today</span>
                    </div>
                    <div class="auth-demo-row">
                        <span class="auth-check"></span>
                        <span>Print the week for Monday</span>
                        <span class="tag">Mon</span>
                    </div>
                </div>
            </div>

            <p class="auth-art-foot">
                You get a dashboard, a calendar, repeats, checklists and exports from day one. No setup wizard.
            </p>
            <p class="auth-art-foot">
                Designed &amp; built by <strong>IMV.tools</strong>.
            </p>
        </aside>

        <div class="auth-form-wrap">
            <form class="auth-form" method="POST" action="<?php echo e(route('register')); ?>">
                <?php echo csrf_field(); ?>

                <div>
                    <h1>Create account</h1>
                    <p class="sub">Three starter categories are added for you.</p>
                </div>

                <?php if($errors->any()): ?>
                    <div class="toast toast-error" style="box-shadow:none"><?php echo e($errors->first()); ?></div>
                <?php endif; ?>

                <div class="field">
                    <label for="name">Name</label>
                    <input id="name" class="input" type="text" name="name" value="<?php echo e(old('name')); ?>" required autofocus autocomplete="name" maxlength="80">
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" class="input" type="email" name="email" value="<?php echo e(old('email')); ?>" required autocomplete="email">
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" class="input" type="password" name="password" required autocomplete="new-password">
                    <span class="hint">At least 8 characters.</span>
                </div>

                <div class="field">
                    <label for="password_confirmation">Confirm password</label>
                    <input id="password_confirmation" class="input" type="password" name="password_confirmation" required autocomplete="new-password">
                </div>

                <button type="submit" class="btn btn-primary" style="justify-content:center">Create account</button>

                <p class="switch">Already have one? <a href="<?php echo e(route('login')); ?>">Sign in</a></p>
            </form>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\codes\Task manager\resources\views/auth/register.blade.php ENDPATH**/ ?>