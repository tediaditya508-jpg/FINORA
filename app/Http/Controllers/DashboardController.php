<?php

namespace App\Http\Controllers;

use App\Models\SavingsGoal;
use App\Models\SavingsTransaction;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'period' => ['nullable', Rule::in(['7d', '30d', '3m', '1y'])],
        ]);

        $period = $validated['period'] ?? $user->dashboard_period;
        $today = CarbonImmutable::today();

        $periodStart = match ($period) {
            '7d' => $today->subDays(6),
            '30d' => $today->subDays(29),
            '3m' => $today->startOfMonth()->subMonths(2),
            '1y' => $today->startOfMonth()->subMonths(11),
            default => $today->subDays(29),
        };

        $totalDeposits = (float) $user->savingsTransactions()
            ->where('type', SavingsTransaction::TYPE_DEPOSIT)
            ->sum('amount');

        $totalWithdrawals = (float) $user->savingsTransactions()
            ->where('type', SavingsTransaction::TYPE_WITHDRAWAL)
            ->sum('amount');

        $totalSavings = round($totalDeposits - $totalWithdrawals, 2);

        $totalGoals = $user->savingsGoals()->count();
        $activeGoals = $user->savingsGoals()->where('status', SavingsGoal::STATUS_ACTIVE)->count();
        $completedGoals = $user->savingsGoals()->where('status', SavingsGoal::STATUS_COMPLETED)->count();
        $cancelledGoals = $user->savingsGoals()->where('status', SavingsGoal::STATUS_CANCELLED)->count();
        $totalTarget = (float) $user->savingsGoals()
            ->where('status', '!=', SavingsGoal::STATUS_CANCELLED)
            ->sum('target_amount');

        $overallProgress = $totalTarget > 0
            ? round(min(100, ($totalSavings / $totalTarget) * 100), 1)
            : 0;

        $recentGoals = $user->savingsGoals()
            ->withBalance()
            ->where('status', '!=', SavingsGoal::STATUS_CANCELLED)
            ->latest()
            ->take(3)
            ->get();

        $recentTransactions = $user->savingsTransactions()
            ->with('savingsGoal')
            ->orderByDesc('transaction_date')
            ->orderByDesc('transaction_time')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        // Keep the historical six-month chart for backwards compatibility.
        $chartEnd = $today->startOfMonth();
        $chartStart = $chartEnd->subMonths(5);

        $chartTransactions = $user->savingsTransactions()
            ->whereDate('transaction_date', '>=', $chartStart->toDateString())
            ->whereDate('transaction_date', '<=', $today->toDateString())
            ->get(['type', 'amount', 'transaction_date']);

        $monthlyChart = [];
        $cursor = $chartStart;

        while ($cursor->lte($chartEnd)) {
            $key = $cursor->format('Y-m');
            $monthTransactions = $chartTransactions->filter(
                fn (SavingsTransaction $transaction) => $transaction->transaction_date->format('Y-m') === $key
            );

            $monthlyChart[] = [
                'key' => $key,
                'label' => $cursor->locale('id')->translatedFormat('M'),
                'full_label' => $cursor->locale('id')->translatedFormat('F Y'),
                'deposit' => (float) $monthTransactions->where('type', SavingsTransaction::TYPE_DEPOSIT)->sum('amount'),
                'withdrawal' => (float) $monthTransactions->where('type', SavingsTransaction::TYPE_WITHDRAWAL)->sum('amount'),
            ];

            $cursor = $cursor->addMonth();
        }

        $chartMax = max(
            1,
            collect($monthlyChart)->max(fn (array $month) => max($month['deposit'], $month['withdrawal'])) ?? 0
        );

        // Period-scoped transactions that drive the interactive dashboard filters.
        $periodTransactions = $user->savingsTransactions()
            ->whereDate('transaction_date', '>=', $periodStart->toDateString())
            ->whereDate('transaction_date', '<=', $today->toDateString())
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get(['type', 'amount', 'transaction_date', 'category']);

        $periodDeposits = (float) $periodTransactions->where('type', SavingsTransaction::TYPE_DEPOSIT)->sum('amount');
        $periodWithdrawals = (float) $periodTransactions->where('type', SavingsTransaction::TYPE_WITHDRAWAL)->sum('amount');
        $periodNet = round($periodDeposits - $periodWithdrawals, 2);
        $periodCount = $periodTransactions->count();

        $depositsBefore = (float) $user->savingsTransactions()
            ->where('type', SavingsTransaction::TYPE_DEPOSIT)
            ->whereDate('transaction_date', '<', $periodStart->toDateString())
            ->sum('amount');

        $withdrawalsBefore = (float) $user->savingsTransactions()
            ->where('type', SavingsTransaction::TYPE_WITHDRAWAL)
            ->whereDate('transaction_date', '<', $periodStart->toDateString())
            ->sum('amount');

        $runningBalance = round($depositsBefore - $withdrawalsBefore, 2);

        $periodChart = [];

        if (in_array($period, ['7d', '30d'], true)) {
            $bucketCursor = $periodStart;

            while ($bucketCursor->lte($today)) {
                $key = $bucketCursor->toDateString();
                $bucketTransactions = $periodTransactions->filter(
                    fn (SavingsTransaction $transaction) => $transaction->transaction_date->toDateString() === $key
                );

                $deposit = (float) $bucketTransactions->where('type', SavingsTransaction::TYPE_DEPOSIT)->sum('amount');
                $withdrawal = (float) $bucketTransactions->where('type', SavingsTransaction::TYPE_WITHDRAWAL)->sum('amount');
                $runningBalance = round($runningBalance + $deposit - $withdrawal, 2);

                $periodChart[] = [
                    'key' => $key,
                    'label' => $bucketCursor->locale('id')->translatedFormat('d/m'),
                    'full_label' => $bucketCursor->locale('id')->translatedFormat('l, d F Y'),
                    'deposit' => $deposit,
                    'withdrawal' => $withdrawal,
                    'balance' => $runningBalance,
                ];

                $bucketCursor = $bucketCursor->addDay();
            }
        } elseif ($period === '3m') {
            $bucketCursor = $periodStart;

            while ($bucketCursor->lte($today)) {
                $bucketEnd = $bucketCursor->addDays(6);

                if ($bucketEnd->gt($today)) {
                    $bucketEnd = $today;
                }

                $startKey = $bucketCursor->toDateString();
                $endKey = $bucketEnd->toDateString();

                $bucketTransactions = $periodTransactions->filter(
                    fn (SavingsTransaction $transaction) => $transaction->transaction_date->toDateString() >= $startKey
                        && $transaction->transaction_date->toDateString() <= $endKey
                );

                $deposit = (float) $bucketTransactions->where('type', SavingsTransaction::TYPE_DEPOSIT)->sum('amount');
                $withdrawal = (float) $bucketTransactions->where('type', SavingsTransaction::TYPE_WITHDRAWAL)->sum('amount');
                $runningBalance = round($runningBalance + $deposit - $withdrawal, 2);

                $periodChart[] = [
                    'key' => $startKey,
                    'label' => $bucketCursor->locale('id')->translatedFormat('d/m'),
                    'full_label' => $bucketCursor->locale('id')->translatedFormat('d M').' – '.$bucketEnd->locale('id')->translatedFormat('d M Y'),
                    'deposit' => $deposit,
                    'withdrawal' => $withdrawal,
                    'balance' => $runningBalance,
                ];

                $bucketCursor = $bucketEnd->addDay();
            }
        } else {
            $bucketCursor = $periodStart->startOfMonth();
            $monthEnd = $today->startOfMonth();

            while ($bucketCursor->lte($monthEnd)) {
                $key = $bucketCursor->format('Y-m');
                $bucketTransactions = $periodTransactions->filter(
                    fn (SavingsTransaction $transaction) => $transaction->transaction_date->format('Y-m') === $key
                );

                $deposit = (float) $bucketTransactions->where('type', SavingsTransaction::TYPE_DEPOSIT)->sum('amount');
                $withdrawal = (float) $bucketTransactions->where('type', SavingsTransaction::TYPE_WITHDRAWAL)->sum('amount');
                $runningBalance = round($runningBalance + $deposit - $withdrawal, 2);

                $periodChart[] = [
                    'key' => $key,
                    'label' => $bucketCursor->locale('id')->translatedFormat('M'),
                    'full_label' => $bucketCursor->locale('id')->translatedFormat('F Y'),
                    'deposit' => $deposit,
                    'withdrawal' => $withdrawal,
                    'balance' => $runningBalance,
                ];

                $bucketCursor = $bucketCursor->addMonth();
            }
        }

        $periodChartMax = max(
            1,
            collect($periodChart)->max(fn (array $bucket) => max($bucket['deposit'], $bucket['withdrawal'])) ?? 0
        );

        $growthBalances = collect($periodChart)->pluck('balance')->map(fn ($value) => (float) $value);
        $growthMax = max(1, (float) ($growthBalances->max() ?? 0));
        $growthMin = min(0, (float) ($growthBalances->min() ?? 0));

        $periodLabel = match ($period) {
            '7d' => '7 hari terakhir',
            '30d' => '30 hari terakhir',
            '3m' => '3 bulan terakhir',
            '1y' => '1 tahun terakhir',
            default => '30 hari terakhir',
        };

        $hour = now()->hour;
        $greeting = match (true) {
            $hour < 11 => 'Selamat pagi',
            $hour < 15 => 'Selamat siang',
            $hour < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };

        return view('dashboard', compact(
            'user',
            'totalSavings',
            'totalDeposits',
            'totalWithdrawals',
            'totalGoals',
            'activeGoals',
            'completedGoals',
            'cancelledGoals',
            'totalTarget',
            'overallProgress',
            'recentGoals',
            'recentTransactions',
            'monthlyChart',
            'chartMax',
            'period',
            'periodLabel',
            'periodStart',
            'periodChart',
            'periodChartMax',
            'periodDeposits',
            'periodWithdrawals',
            'periodNet',
            'periodCount',
            'growthMax',
            'growthMin',
            'greeting',
        ));
    }
}
