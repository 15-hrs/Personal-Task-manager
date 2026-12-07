<?php

namespace App\Http\Controllers;

use App\Models\FinanceBudget;
use App\Models\FinanceTransaction;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $month = now()->format('Y-m');
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();
        $financeCategories = collect([
            'Food',
            'Transport',
            'Housing',
            'Bills',
            'Shopping',
            'Health',
            'Entertainment',
            'Education',
            'Salary',
            'Freelance',
            'Other',
        ])->merge(
            $user->financeTransactions()
                ->select('category')
                ->distinct()
                ->orderBy('category')
                ->pluck('category')
        )->merge(
            $user->financeBudgets()->pluck('category')
        )->unique(fn ($category) => mb_strtolower($category))
            ->values();

        $transactions = $user->financeTransactions()
            ->whereBetween('transaction_date', [$monthStart, $monthEnd])
            ->latest('transaction_date')
            ->latest('id')
            ->get();

        $income = (float) $transactions->where('type', 'income')->sum('amount');
        $expenses = (float) $transactions->where('type', 'expense')->sum('amount');
        $balance = $income - $expenses;

        $categorySpend = $transactions->where('type', 'expense')
            ->groupBy('category')
            ->map(fn ($rows) => (float) $rows->sum('amount'))
            ->sortDesc();

        $budgets = $user->financeBudgets()
            ->where('month', $month)
            ->orderBy('category')
            ->get()
            ->map(function (FinanceBudget $budget) use ($transactions) {
                $spent = (float) $transactions
                    ->where('type', 'expense')
                    ->where('category', $budget->category)
                    ->sum('amount');
                $budget->spent = $spent;
                $budget->remaining = (float) $budget->monthly_limit - $spent;
                $budget->percent = (float) $budget->monthly_limit > 0
                    ? min(100, round($spent / (float) $budget->monthly_limit * 100))
                    : 100;
                return $budget;
            });

        $daily = collect(range(1, now()->daysInMonth))->map(function ($day) use ($transactions, $monthStart) {
            $date = $monthStart->copy()->day($day);
            $expense = (float) $transactions
                ->where('type', 'expense')
                ->filter(fn ($row) => $row->transaction_date->isSameDay($date))
                ->sum('amount');
            return ['day' => $day, 'amount' => $expense];
        });
        $peakSpend = max(1, (float) $daily->max('amount'));

        return view('finance', compact(
            'transactions',
            'income',
            'expenses',
            'balance',
            'categorySpend',
            'budgets',
            'daily',
            'peakSpend',
            'month',
            'financeCategories'
        ));
    }

    public function storeTransaction(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(['income', 'expense'])],
            'category' => ['required', 'string', 'max:60'],
            'custom_category' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:120'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999'],
            'transaction_date' => ['required', 'date'],
        ]);

        if ($validated['category'] === '__new__') {
            $validated['category'] = $request->validate([
                'custom_category' => ['required', 'string', 'max:60'],
            ])['custom_category'];
        }
        unset($validated['custom_category']);

        $request->user()->financeTransactions()->create($validated);

        return back()->with('status', 'Transaction added.');
    }

    public function destroyTransaction(Request $request, FinanceTransaction $transaction)
    {
        abort_unless($transaction->user_id === $request->user()->id, 404);
        $transaction->delete();

        return back()->with('status', 'Transaction removed.');
    }

    public function storeBudget(Request $request)
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:60'],
            'monthly_limit' => ['required', 'numeric', 'min:0.01', 'max:9999999999'],
        ]);
        $month = now()->format('Y-m');

        $request->user()->financeBudgets()->updateOrCreate(
            ['category' => $validated['category'], 'month' => $month],
            ['monthly_limit' => $validated['monthly_limit']]
        );

        return back()->with('status', 'Budget saved.');
    }

    public function destroyBudget(Request $request, FinanceBudget $budget)
    {
        abort_unless($budget->user_id === $request->user()->id, 404);
        $budget->delete();

        return back()->with('status', 'Budget removed.');
    }
}
