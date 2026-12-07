<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Tasks · <?php echo e($generatedAt->format('Y-m-d')); ?></title>
    <style>
        @page { margin: 34px 34px 42px; }
        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 9.5px;
            color: #14130f;
            line-height: 1.45;
        }
        h1 { font-size: 20px; margin: 0 0 2px; letter-spacing: -0.4px; }
        .meta { font-size: 9px; color: #6b6759; margin-bottom: 14px; }
        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .summary td {
            border: 1px solid #ded9c9;
            padding: 7px 9px;
            width: 33%;
        }
        .summary .k { font-size: 8px; color: #6b6759; text-transform: uppercase; letter-spacing: 0.4px; }
        .summary .v { font-size: 16px; font-weight: bold; }

        table.tasks { width: 100%; border-collapse: collapse; }
        table.tasks th {
            background: #f5c518;
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            text-align: left;
            padding: 6px 7px;
            border-bottom: 1px solid #14130f;
        }
        table.tasks td {
            padding: 6px 7px;
            border-bottom: 1px solid #e8e3d5;
            vertical-align: top;
        }
        table.tasks tr:nth-child(even) td { background: #fbfaf5; }
        .title { font-weight: bold; }
        .muted { color: #6b6759; }
        .overdue { color: #b42318; font-weight: bold; }
        .done { color: #17784f; }
        .footer {
            position: fixed;
            bottom: -22px;
            left: 0;
            right: 0;
            font-size: 8px;
            color: #8d897c;
            text-align: center;
        }
        .bar { height: 3px; background: #14130f; margin-bottom: 14px; }
    </style>
</head>
<body>
    <div class="bar"></div>

    <h1>Task list</h1>
    <p class="meta">
        <?php echo e($user->name); ?> · generated <?php echo e($generatedAt->format('M j, Y \a\t g:i A')); ?>

    </p>

    <table class="summary">
        <tr>
            <td>
                <div class="k">Tasks in report</div>
                <div class="v"><?php echo e($summary['total']); ?></div>
            </td>
            <td>
                <div class="k">Completed</div>
                <div class="v"><?php echo e($summary['done']); ?></div>
            </td>
            <td>
                <div class="k">Overdue</div>
                <div class="v"><?php echo e($summary['overdue']); ?></div>
            </td>
        </tr>
    </table>

    <table class="tasks">
        <thead>
            <tr>
                <th style="width: 38%">Task</th>
                <th style="width: 12%">Status</th>
                <th style="width: 11%">Priority</th>
                <th style="width: 16%">Category</th>
                <th style="width: 23%">Due</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <span class="title"><?php echo e($task->title); ?></span>
                        <?php if($task->tags->isNotEmpty()): ?>
                            <br><span class="muted"><?php echo e($task->tags->pluck('name')->map(fn ($t) => '#'.$t)->implode(' ')); ?></span>
                        <?php endif; ?>
                    </td>
                    <td class="<?php echo e($task->status === 'completed' ? 'done' : ''); ?>"><?php echo e($task->status_label); ?></td>
                    <td><?php echo e($task->priority_label); ?></td>
                    <td><?php echo e($task->category?->name ?? '—'); ?></td>
                    <td class="<?php echo e($task->is_overdue ? 'overdue' : ''); ?>">
                        <?php echo e($task->due_at?->format('M j, Y') ?? 'No date'); ?>

                        <?php if($task->recurrence): ?>
                            <br><span class="muted">Repeats <?php echo e(strtolower($task->recurrence)); ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="muted">No tasks matched this report.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">Taskline · <?php echo e($user->email); ?></div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\codes\Task manager\resources\views/exports/tasks-pdf.blade.php ENDPATH**/ ?>