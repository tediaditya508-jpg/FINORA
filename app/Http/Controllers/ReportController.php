<?php

namespace App\Http\Controllers;

use App\Models\SavingsTransaction;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        return view('reports.index', $this->buildReport($request));
    }

    /**
     * Download the selected report period as an Excel-compatible CSV file.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $report = $this->buildReport($request);
        $transactions = $report['periodTransactionsFull'];

        $filename = 'laporan-finora-'.$report['start']->format('Ymd').'-'.$report['end']->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($report, $transactions) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM so Excel detects Indonesian characters correctly.
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Tanggal',
                'Waktu',
                'Jenis',
                'Target Tabungan',
                'Kategori',
                'Alasan',
                'Metode',
                'Nominal',
                'Saldo Setelah',
                'Catatan',
            ]);

            foreach ($transactions as $transaction) {
                fputcsv($handle, [
                    $transaction->transaction_date->format('Y-m-d'),
                    $transaction->transaction_time ? substr((string) $transaction->transaction_time, 0, 5) : '',
                    $transaction->type_label,
                    $transaction->savingsGoal?->name ?? '-',
                    $transaction->category_label,
                    $transaction->reason ?? '',
                    $transaction->method_label ?? '',
                    (float) $transaction->amount,
                    (float) $transaction->balance_after,
                    $transaction->description ?? '',
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['Total Setoran', '', '', '', '', '', '', (float) $report['totalDeposits']]);
            fputcsv($handle, ['Total Penarikan', '', '', '', '', '', '', (float) $report['totalWithdrawals']]);
            fputcsv($handle, ['Arus Bersih', '', '', '', '', '', '', (float) $report['netPeriod']]);
            fputcsv($handle, ['Saldo Keseluruhan', '', '', '', '', '', '', (float) $report['overallBalance']]);
            fputcsv($handle, ['Periode', $report['periodLabel']]);

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Printable report that users can save as PDF from the browser dialog.
     */
    public function printReport(Request $request): View
    {
        return view('reports.print', $this->buildReport($request));
    }

    /**
     * Shared report data for the HTML, CSV, and print/PDF outputs.
     *
     * @return array<string, mixed>
     */
    private function buildReport(Request $request): array
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'period' => ['nullable', Rule::in(['1m', '3m', '6m', '12m', 'year', 'all', 'custom'])],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $period = $validated['period'] ?? '3m';
        $today = CarbonImmutable::today();
        $end = $today;
        $start = match ($period) {
            '1m' => $today->startOfMonth(),
            '3m' => $today->startOfMonth()->subMonths(2),
            '6m' => $today->startOfMonth()->subMonths(5),
            '12m' => $today->startOfMonth()->subMonths(11),
            'year' => $today->startOfYear(),
            'all' => $this->firstTransactionMonth($user) ?? $today->startOfMonth(),
            default => $today->startOfMonth()->subMonths(2),
        };

        if ($period === 'custom') {
            if (! empty($validated['start_date']) && ! empty($validated['end_date'])) {
                $start = CarbonImmutable::parse($validated['start_date'])->startOfDay();
                $end = CarbonImmutable::parse($validated['end_date'])->startOfDay();

                if ($end->gt($today)) {
                    $end = $today;
                }

                if ($start->gt($end)) {
                    [$start, $end] = [$end, $start];
                }
            } else {
                $period = '3m';
                $start = $today->startOfMonth()->subMonths(2);
            }
        }

        $periodTransactions = $user->savingsTransactions()
            ->whereDate('transaction_date', '>=', $start->toDateString())
            ->whereDate('transaction_date', '<=', $end->toDateString())
            ->get(['type', 'amount', 'transaction_date', 'category']);

        $periodTransactionsFull = $user->savingsTransactions()
            ->with('savingsGoal:id,name')
            ->whereDate('transaction_date', '>=', $start->toDateString())
            ->whereDate('transaction_date', '<=', $end->toDateString())
            ->orderBy('transaction_date')
            ->orderBy('transaction_time')
            ->orderBy('id')
            ->get();

        $totalDeposits = (float) $periodTransactions->where('type', 'deposit')->sum('amount');
        $totalWithdrawals = (float) $periodTransactions->where('type', 'withdrawal')->sum('amount');
        $netPeriod = round($totalDeposits - $totalWithdrawals, 2);

        $overallDeposits = (float) $user->savingsTransactions()->where('type', 'deposit')->sum('amount');
        $overallWithdrawals = (float) $user->savingsTransactions()->where('type', 'withdrawal')->sum('amount');
        $overallBalance = round($overallDeposits - $overallWithdrawals, 2);

        $allTransactions = $user->savingsTransactions()
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get(['type', 'amount', 'transaction_date']);

        // Keep the chart readable: show at most the last 12 months of the period.
        $chartEnd = $end->startOfMonth();
        $chartStart = $start->startOfMonth();

        if ($chartStart->diffInMonths($chartEnd) > 11) {
            $chartStart = $chartEnd->subMonths(11);
        }

        $chartLimited = $start->startOfMonth()->lt($chartStart);

        $monthly = [];
        $balanceBefore = (float) $allTransactions
            ->filter(fn ($transaction) => $transaction->transaction_date->lt($chartStart))
            ->sum(fn ($transaction) => $transaction->type === 'deposit'
                ? (float) $transaction->amount
                : -(float) $transaction->amount);

        $runningBalance = $balanceBefore;
        $cursor = $chartStart;

        while ($cursor->lte($chartEnd)) {
            $key = $cursor->format('Y-m');
            $deposits = (float) $allTransactions
                ->filter(fn ($transaction) => $transaction->transaction_date->format('Y-m') === $key && $transaction->type === 'deposit')
                ->sum('amount');
            $withdrawals = (float) $allTransactions
                ->filter(fn ($transaction) => $transaction->transaction_date->format('Y-m') === $key && $transaction->type === 'withdrawal')
                ->sum('amount');

            $runningBalance += $deposits - $withdrawals;

            $monthly[] = [
                'key' => $key,
                'label' => $cursor->locale('id')->translatedFormat('M Y'),
                'full_label' => $cursor->locale('id')->translatedFormat('F Y'),
                'deposit' => $deposits,
                'withdrawal' => $withdrawals,
                'net' => $deposits - $withdrawals,
                'balance' => round($runningBalance, 2),
            ];

            $cursor = $cursor->addMonth();
        }

        $maxMonthly = max(1, collect($monthly)->max(fn (array $month) => max($month['deposit'], $month['withdrawal'])) ?? 0);
        $maxBalance = (float) (collect($monthly)->max('balance') ?? 0);
        $minBalance = (float) (collect($monthly)->min('balance') ?? 0);

        $goals = $user->savingsGoals()
            ->withBalance()
            ->latest()
            ->get();

        $categoryTotals = $periodTransactions
            ->where('type', 'withdrawal')
            ->groupBy('category')
            ->map(fn ($transactions, $category) => [
                'label' => SavingsTransaction::CATEGORIES[$category] ?? 'Kebutuhan lainnya',
                'total' => (float) $transactions->sum('amount'),
            ])
            ->sortByDesc('total')
            ->values();

        $periodLabel = $start->locale('id')->translatedFormat('d M Y').' – '.$end->locale('id')->translatedFormat('d M Y');

        return compact(
            'period',
            'start',
            'end',
            'periodLabel',
            'chartLimited',
            'totalDeposits',
            'totalWithdrawals',
            'netPeriod',
            'overallDeposits',
            'overallWithdrawals',
            'overallBalance',
            'monthly',
            'maxMonthly',
            'maxBalance',
            'minBalance',
            'goals',
            'periodTransactions',
            'periodTransactionsFull',
            'categoryTotals',
        );
    }

    private function firstTransactionMonth(User $user): ?CarbonImmutable
    {
        $date = $user->savingsTransactions()->oldest('transaction_date')->value('transaction_date');

        return $date ? CarbonImmutable::parse($date)->startOfMonth() : null;
    }
}
