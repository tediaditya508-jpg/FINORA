<?php

namespace App\Http\Controllers;

use App\Models\SavingsGoal;
use App\Models\SavingsTransaction;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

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

        // Six-month income/expense chart sourced entirely from the database.
        $chartEnd = CarbonImmutable::today()->startOfMonth();
        $chartStart = $chartEnd->subMonths(5);

        $chartTransactions = $user->savingsTransactions()
            ->whereDate('transaction_date', '>=', $chartStart->toDateString())
            ->whereDate('transaction_date', '<=', CarbonImmutable::today()->toDateString())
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
            'greeting',
        ));
    }
}
