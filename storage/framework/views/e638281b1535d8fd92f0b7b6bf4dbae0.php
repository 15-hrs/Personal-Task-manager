<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="theme-<?php echo e(auth()->user()?->theme ?? 'light'); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> · <?php echo e(config('app.name', 'Task Manager')); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script src="<?php echo e(asset('js/brand-intro-init.js')); ?>"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
    <script>
        // Apply the saved theme before paint so there is no flash.
        try {
            const saved = localStorage.getItem('theme');
            const server = document.documentElement.className.match(/theme-(light|dark)/)?.[1];
            if (saved && saved !== server) {
                document.documentElement.classList.toggle('theme-dark', saved === 'dark');
            }
        } catch (e) {}
    </script>
</head>
<body>
    <div class="app">
        <aside class="sidebar" id="sidebar">
            <a href="<?php echo e(route('dashboard')); ?>" class="brand">
                <span class="brand-mark" data-brand-target>IVM</span>
            </a>

            <nav class="nav" aria-label="Main">
                <span class="nav-label">Workspace</span>

                <a href="<?php echo e(route('dashboard')); ?>" class="nav-item <?php echo e(request()->routeIs('dashboard') ? 'is-active' : ''); ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
                    <span>Dashboard</span>
                </a>

                <a href="<?php echo e(route('tasks.index')); ?>" class="nav-item <?php echo e(request()->routeIs('tasks.*') ? 'is-active' : ''); ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6h11"/><path d="M9 12h11"/><path d="M9 18h11"/><path d="M4 6l1 1 2-2"/><path d="M4 12l1 1 2-2"/><path d="M4 18l1 1 2-2"/></svg>
                    <span>Tasks</span>
                    <?php if(($navCounts['open'] ?? 0) > 0): ?>
                        <span class="nav-count"><?php echo e($navCounts['open']); ?></span>
                    <?php endif; ?>
                </a>

                <a href="<?php echo e(route('calendar')); ?>" class="nav-item <?php echo e(request()->routeIs('calendar') ? 'is-active' : ''); ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 10h18"/></svg>
                    <span>Calendar</span>
                </a>

                <a href="<?php echo e(route('organize')); ?>" class="nav-item <?php echo e(request()->routeIs('organize') ? 'is-active' : ''); ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                    <span>Organize</span>
                </a>

                <a href="<?php echo e(route('finance')); ?>" class="nav-item <?php echo e(request()->routeIs('finance') ? 'is-active' : ''); ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h3"/></svg>
                    <span>Finance</span>
                </a>

                <span class="nav-label">Account</span>

                <a href="<?php echo e(route('settings')); ?>" class="nav-item <?php echo e(request()->routeIs('settings') ? 'is-active' : ''); ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.9.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.9V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/></svg>
                    <span>Settings</span>
                </a>
            </nav>

            <div class="sidebar-foot">
                <button type="button" class="theme-switch" data-theme-toggle aria-pressed="<?php echo e(auth()->user()?->theme === 'dark' ? 'true' : 'false'); ?>">
                    <span class="check" style="gap:6px">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                        <span data-theme-label><?php echo e(auth()->user()?->theme === 'dark' ? 'Dark' : 'Light'); ?></span>
                    </span>
                    <span class="hint">theme</span>
                </button>

                <div class="user-chip">
                    <span class="avatar"><?php echo e(auth()->user()?->initials()); ?></span>
                    <span class="user-meta">
                        <span class="user-name"><?php echo e(auth()->user()?->name); ?></span>
                        <span class="user-mail"><?php echo e(auth()->user()?->email); ?></span>
                    </span>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="logout-btn" aria-label="Sign out">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
                        </button>
                    </form>
                </div>

                <div class="brand-credit">Created by <strong>IVM.tools</strong></div>
            </div>
        </aside>

        <div class="main">
            <header class="topbar">
                <button type="button" class="icon-btn hamburger" data-sidebar-toggle aria-label="Open navigation">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>

                <a href="<?php echo e(route('dashboard')); ?>" class="mobile-brand" aria-label="IVM.tools home">
                    <span class="brand-mark" data-brand-target>IVM</span>
                </a>

                <div style="min-width:0">
                    <h1><?php echo $__env->yieldContent('heading', 'Dashboard'); ?></h1>
                    <div class="topbar-sub"><?php echo $__env->yieldContent('subheading', now()->format('l, F j')); ?></div>
                </div>

                <span class="topbar-spacer"></span>

                <form class="quick-search" method="GET" action="<?php echo e(route('tasks.index')); ?>" role="search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                    <input type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="Search tasks…" aria-label="Search tasks">
                </form>

                <div class="dropdown">
                    <button type="button" class="icon-btn" data-dropdown="notif-panel" aria-label="Notifications">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 1 0-12 0c0 6-2 7-2 7h16s-2-1-2-7"/><path d="M10.3 20a2 2 0 0 0 3.4 0"/></svg>
                        <?php if(($unreadCount ?? 0) > 0): ?>
                            <span class="dot" data-unread-count><?php echo e($unreadCount); ?></span>
                        <?php endif; ?>
                    </button>
                    <div class="dropdown-panel wide" id="notif-panel" data-feed>
                        <div class="dropdown-head">Notifications</div>
                        <div class="empty" style="padding:22px 10px"><p>Open to load your reminders.</p></div>
                    </div>
                </div>

                <button type="button" class="btn btn-primary" data-modal-open="task-modal">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                    New task
                </button>
            </header>

            <main class="content">
                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>

    <?php echo $__env->make('partials.task-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('partials.brand-intro', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="toast-stack">
        <?php if(session('status')): ?>
            <div class="toast" data-toast><?php echo e(session('status')); ?></div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="toast toast-error" data-toast><?php echo e($errors->first()); ?></div>
        <?php endif; ?>
    </div>

    <script src="<?php echo e(asset('js/app.js')); ?>" defer></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\codes\Task manager\resources\views/layouts/app.blade.php ENDPATH**/ ?>