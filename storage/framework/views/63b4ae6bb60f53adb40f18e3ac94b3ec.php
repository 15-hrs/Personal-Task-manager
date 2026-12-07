<?php $__env->startSection('title', 'Finance'); ?>
<?php $__env->startSection('heading', 'Finance'); ?>
<?php $__env->startSection('subheading', now()->format('F Y')); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head">
        <div>
            <h2>Your monthly overview</h2>
            <p class="lede">Track money coming in, spending, and category budgets.</p>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <button type="button" class="btn" data-modal-open="budget-modal">Set budget</button>
            <button type="button" class="btn btn-primary" data-modal-open="transaction-modal">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                Add transaction
            </button>
        </div>
    </div>

    <section class="stat-row finance-stat-row" aria-label="Monthly finance summary">
        <article class="stat tone-ok">
            <span class="stat-label">Income</span>
            <span class="stat-value">$<?php echo e(number_format($income, 2)); ?></span>
            <span class="stat-foot">This month</span>
        </article>
        <article class="stat tone-danger">
            <span class="stat-label">Expenses</span>
            <span class="stat-value">$<?php echo e(number_format($expenses, 2)); ?></span>
            <span class="stat-foot"><?php echo e($expenses > 0 ? round(($expenses / max(1, $income + $expenses)) * 100) : 0); ?>% of money activity</span>
        </article>
        <article class="stat <?php echo e($balance >= 0 ? 'tone-info' : 'tone-danger'); ?>">
            <span class="stat-label">Available</span>
            <span class="stat-value">$<?php echo e(number_format($balance, 2)); ?></span>
            <span class="stat-foot"><?php echo e($balance >= 0 ? 'Income minus expenses' : 'Spending is above income'); ?></span>
        </article>
        <article class="stat tone-accent">
            <span class="stat-label">Transactions</span>
            <span class="stat-value"><?php echo e($transactions->count()); ?></span>
            <span class="stat-foot">Recorded this month</span>
        </article>
    </section>

    <div class="dash-grid">
        <div class="stack">
            <section class="card">
                <div class="card-head">
                    <h3>Daily spending</h3>
                    <span class="hint"><?php echo e(now()->format('F')); ?></span>
                </div>
                <div class="finance-chart" role="img" aria-label="Daily expenses for the current month">
                    <?php $__currentLoopData = $daily; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($day['day'] === 1 || $day['day'] % 5 === 0 || $day['day'] === now()->daysInMonth): ?>
                            <div class="finance-chart-col">
                                <span class="finance-bar" style="height:<?php echo e(max(3, round($day['amount'] / $peakSpend * 120))); ?>px" title="$<?php echo e(number_format($day['amount'], 2)); ?>"></span>
                                <span class="finance-chart-day"><?php echo e($day['day']); ?></span>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>

            <section class="card">
                <div class="card-head">
                    <h3>Recent transactions</h3>
                    <span class="hint"><?php echo e($transactions->count()); ?> this month</span>
                </div>
                <?php if($transactions->isEmpty()): ?>
                    <div class="empty">
                        <span class="glyph">$</span>
                        <h4>No transactions yet</h4>
                        <p>Add income or an expense to start your monthly overview.</p>
                    </div>
                <?php else: ?>
                    <div class="transaction-list">
                        <?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="transaction-row">
                                <div class="transaction-icon <?php echo e($transaction->type === 'income' ? 'is-income' : 'is-expense'); ?>">
                                    <?php echo e($transaction->type === 'income' ? '+' : '-'); ?>

                                </div>
                                <div class="transaction-copy">
                                    <strong><?php echo e($transaction->description ?: $transaction->category); ?></strong>
                                    <span><?php echo e($transaction->category); ?> · <?php echo e($transaction->transaction_date->format('M j')); ?></span>
                                </div>
                                <strong class="transaction-amount <?php echo e($transaction->type === 'income' ? 'is-income' : ''); ?>">
                                    <?php echo e($transaction->type === 'income' ? '+' : '-'); ?>$<?php echo e(number_format($transaction->amount, 2)); ?>

                                </strong>
                                <form method="POST" action="<?php echo e(route('finance.transactions.destroy', $transaction)); ?>" onsubmit="return confirm('Remove this transaction?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="icon-btn transaction-delete" aria-label="Remove transaction">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V3h8v3M19 6l-1 15H6L5 6M10 11v6M14 11v6"/></svg>
                                    </button>
                                </form>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>

        <div class="stack">
            <section class="card">
                <div class="card-head"><h3>Spending by category</h3></div>
                <?php if($categorySpend->isEmpty()): ?>
                    <div class="empty"><p>No expenses recorded this month.</p></div>
                <?php else: ?>
                    <?php
                        $pieColors = ['#f5c518', '#e68a9a', '#5a78d1', '#55a88a', '#9a74d1', '#d7864f'];
                        $pieSegments = [];
                        $pieStart = 0;
                        foreach ($categorySpend->take(6) as $category => $amount) {
                            $share = $expenses > 0 ? ($amount / $expenses) * 100 : 0;
                            $pieEnd = $pieStart + $share;
                            $pieSegments[] = $pieColors[count($pieSegments) % count($pieColors)].' '.$pieStart.'% '.$pieEnd.'%';
                            $pieStart = $pieEnd;
                        }
                    ?>
                    <div class="finance-pie-wrap">
                        <div class="finance-pie" style="background:conic-gradient(<?php echo e(implode(', ', $pieSegments)); ?>)" role="img" aria-label="Pie chart of monthly spending by category"></div>
                        <div class="pie-total">
                            <span>Total spent</span>
                            <strong>$<?php echo e(number_format($expenses, 2)); ?></strong>
                        </div>
                    </div>
                    <div class="priority-list">
                        <?php $__currentLoopData = $categorySpend->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category => $amount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $share = $expenses > 0 ? round($amount / $expenses * 100) : 0; ?>
                            <div class="category-spend-row">
                                <span><?php echo e($category); ?></span>
                                <span class="priority-track"><span class="priority-fill" style="width:<?php echo e($share); ?>%"></span></span>
                                <strong>$<?php echo e(number_format($amount, 2)); ?></strong>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </section>

            <section class="card">
                <div class="card-head">
                    <h3>Monthly budgets</h3>
                    <span class="hint"><?php echo e($budgets->count()); ?> set</span>
                </div>
                <?php if($budgets->isEmpty()): ?>
                    <div class="empty">
                        <p>Create a budget to keep spending in check.</p>
                    </div>
                <?php else: ?>
                    <div class="budget-list">
                        <?php $__currentLoopData = $budgets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $budget): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="budget-row <?php echo e($budget->remaining < 0 ? 'is-over' : ''); ?>">
                                <div class="budget-head">
                                    <strong><?php echo e($budget->category); ?></strong>
                                    <span>$<?php echo e(number_format($budget->spent, 2)); ?> / $<?php echo e(number_format($budget->monthly_limit, 2)); ?></span>
                                </div>
                                <div class="budget-track"><span style="width:<?php echo e($budget->percent); ?>%"></span></div>
                                <div class="budget-foot">
                                    <span><?php echo e($budget->remaining >= 0 ? '$'.number_format($budget->remaining, 2).' left' : '$'.number_format(abs($budget->remaining), 2).' over'); ?></span>
                                    <form method="POST" action="<?php echo e(route('finance.budgets.destroy', $budget)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="link">Remove</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>

    <div class="modal" id="transaction-modal" aria-hidden="true">
        <button type="button" class="modal-backdrop" data-modal-close aria-label="Close"></button>
        <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="transaction-title">
            <div class="modal-head">
                <h3 id="transaction-title">Add transaction</h3>
                <button type="button" class="icon-btn" data-modal-close aria-label="Close"><span aria-hidden="true">×</span></button>
            </div>
            <form method="POST" action="<?php echo e(route('finance.transactions.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="modal-body form-grid">
                    <fieldset class="field finance-type-field">
                        <legend class="field-label">Type</legend>
                        <div class="finance-type-toggle">
                            <label class="finance-type-option">
                                <input type="radio" name="type" value="expense" checked required>
                                <span>Expense</span>
                            </label>
                            <label class="finance-type-option">
                                <input type="radio" name="type" value="income" required>
                                <span>Income</span>
                            </label>
                        </div>
                    </fieldset>
                    <div class="field">
                        <label for="finance-amount">Amount</label>
                        <input id="finance-amount" class="input" type="number" name="amount" min="0.01" step="0.01" required>
                    </div>
                    <fieldset class="field finance-category-field span-2">
                        <legend class="field-label">Category</legend>
                        <div class="finance-category-options" id="finance-category-options">
                            <?php $__currentLoopData = $financeCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <label class="finance-category-option">
                                    <input type="radio" name="category" value="<?php echo e($category); ?>" <?php if(old('category') === $category || (! old('category') && $loop->first)): echo 'checked'; endif; ?> required>
                                    <span><?php echo e($category); ?></span>
                                </label>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <label class="finance-category-option is-new-category">
                                <input type="radio" name="category" value="__new__" <?php if(old('category') === '__new__' || (! old('category') && $financeCategories->isEmpty())): echo 'checked'; endif; ?> required>
                                <span>+ Add new category</span>
                            </label>
                        </div>
                        <div class="field finance-new-category-field" id="finance-new-category-field" <?php if(old('category') !== '__new__' && ! $financeCategories->isEmpty()): ?> hidden <?php endif; ?>>
                            <label for="finance-new-category">New category name</label>
                            <input id="finance-new-category" class="input" type="text" name="custom_category" maxlength="60" value="<?php echo e(old('custom_category')); ?>" placeholder="e.g. Groceries" <?php if(old('category') === '__new__' || $financeCategories->isEmpty()): echo 'required'; endif; ?> <?php if(old('category') !== '__new__' && ! $financeCategories->isEmpty()): echo 'disabled'; endif; ?>>
                        </div>
                    </fieldset>
                    <div class="field">
                        <label for="finance-date">Date</label>
                        <input id="finance-date" class="input" type="date" name="transaction_date" value="<?php echo e(now()->format('Y-m-d')); ?>" required>
                    </div>
                    <div class="field span-2">
                        <label for="finance-description">Description <span class="hint">(optional)</span></label>
                        <input id="finance-description" class="input" type="text" name="description" maxlength="120" placeholder="What was this for?">
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn" data-modal-close>Cancel</button>
                    <button type="submit" class="btn btn-primary">Save transaction</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal" id="budget-modal" aria-hidden="true">
        <button type="button" class="modal-backdrop" data-modal-close aria-label="Close"></button>
        <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="budget-title">
            <div class="modal-head">
                <h3 id="budget-title">Set monthly budget</h3>
                <button type="button" class="icon-btn" data-modal-close aria-label="Close"><span aria-hidden="true">×</span></button>
            </div>
            <form method="POST" action="<?php echo e(route('finance.budgets.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="modal-body form-grid">
                    <div class="field span-2">
                        <label for="budget-category">Category</label>
                        <input id="budget-category" class="input" type="text" name="category" maxlength="60" placeholder="Food" required>
                    </div>
                    <div class="field span-2">
                        <label for="budget-limit">Monthly limit</label>
                        <input id="budget-limit" class="input" type="number" name="monthly_limit" min="0.01" step="0.01" required>
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn" data-modal-close>Cancel</button>
                    <button type="submit" class="btn btn-primary">Save budget</button>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        (() => {
            const options = document.getElementById('finance-category-options');
            const newCategoryField = document.getElementById('finance-new-category-field');
            const newCategoryInput = document.getElementById('finance-new-category');
            if (!options || !newCategoryField || !newCategoryInput) return;

            const updateCategoryInput = () => {
                const selected = options.querySelector('input[name="category"]:checked');
                const isNewCategory = selected?.value === '__new__';
                newCategoryField.hidden = !isNewCategory;
                newCategoryInput.disabled = !isNewCategory;
                newCategoryInput.required = isNewCategory;
                if (isNewCategory) newCategoryInput.focus();
            };

            options.addEventListener('change', updateCategoryInput);
        })();
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\codes\Task manager\resources\views/finance.blade.php ENDPATH**/ ?>