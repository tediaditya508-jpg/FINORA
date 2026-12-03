<?php

namespace App\Http\Controllers;

use App\Models\SavingsGoal;
use App\Models\SavingsTransaction;
use App\Models\User;
use App\Notifications\GoalCompleted;
use App\Notifications\TransactionRecorded;
use App\Services\SavingsLedger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SavingsTransactionController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', Rule::in([SavingsTransaction::TYPE_DEPOSIT, SavingsTransaction::TYPE_WITHDRAWAL])],
            'goal_id' => ['nullable', 'integer', Rule::exists('savings_goals', 'id')->where('user_id', $user->id)],
            'category' => ['nullable', Rule::in(array_keys(SavingsTransaction::CATEGORIES))],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
        ]);

        if (! empty($filters['date_from']) && ! empty($filters['date_to']) && $filters['date_to'] < $filters['date_from']) {
            throw ValidationException::withMessages([
                'date_to' => 'Tanggal akhir tidak boleh lebih awal dari tanggal mulai.',
            ]);
        }

        $query = $user->savingsTransactions()->with('savingsGoal');

        if (! empty($filters['search'])) {
            $term = '%'.$filters['search'].'%';
            $matchingCategories = collect(SavingsTransaction::CATEGORIES)
                ->filter(fn (string $label) => Str::contains(Str::lower($label), Str::lower($filters['search'])))
                ->keys();

            $query->where(function ($query) use ($term, $matchingCategories) {
                $query->where('description', 'like', $term)
                    ->orWhere('reason', 'like', $term)
                    ->orWhereHas('savingsGoal', fn ($query) => $query->where('name', 'like', $term));

                if ($matchingCategories->isNotEmpty()) {
                    $query->orWhereIn('category', $matchingCategories);
                }
            });
        }

        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (! empty($filters['goal_id'])) {
            $query->where('savings_goal_id', $filters['goal_id']);
        }

        if (! empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('transaction_date', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('transaction_date', '<=', $filters['date_to']);
        }

        $filteredDeposits = (float) (clone $query)->where('type', SavingsTransaction::TYPE_DEPOSIT)->sum('amount');
        $filteredWithdrawals = (float) (clone $query)->where('type', SavingsTransaction::TYPE_WITHDRAWAL)->sum('amount');

        $transactions = $query
            ->orderByDesc('transaction_date')
            ->orderByDesc('transaction_time')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $goals = $user->savingsGoals()->withBalance()->orderBy('name')->get();

        return view('transactions.index', compact(
            'transactions',
            'goals',
            'filters',
            'filteredDeposits',
            'filteredWithdrawals',
        ));
    }

    public function create(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $goals = $user->savingsGoals()
            ->withBalance()
            ->where('status', '!=', SavingsGoal::STATUS_CANCELLED)
            ->orderBy('name')
            ->get();

        $type = in_array($request->query('type'), [SavingsTransaction::TYPE_DEPOSIT, SavingsTransaction::TYPE_WITHDRAWAL], true)
            ? $request->query('type')
            : SavingsTransaction::TYPE_DEPOSIT;

        $selectedGoalId = $request->integer('goal_id');
        if ($selectedGoalId === 0 || ! $goals->contains('id', $selectedGoalId)) {
            $selectedGoalId = $goals->count() === 1 ? $goals->first()->id : null;
        }

        return view('transactions.create', [
            'goals' => $goals,
            'type' => $type,
            'selectedGoalId' => $selectedGoalId,
            'categories' => SavingsTransaction::CATEGORIES,
            'methods' => SavingsTransaction::METHODS,
            'reasonSuggestions' => SavingsTransaction::REASON_SUGGESTIONS,
        ]);
    }

    public function store(Request $request, SavingsLedger $ledger): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $type = (string) $request->input('type');

        $methodRules = $type === SavingsTransaction::TYPE_DEPOSIT
            ? ['required', Rule::in(array_keys(SavingsTransaction::METHODS))]
            : ['nullable', Rule::in(array_keys(SavingsTransaction::METHODS))];

        $validated = $request->validate([
            'savings_goal_id' => [
                'required',
                'integer',
                Rule::exists('savings_goals', 'id')->where('user_id', $user->id),
            ],
            'type' => ['required', Rule::in([SavingsTransaction::TYPE_DEPOSIT, SavingsTransaction::TYPE_WITHDRAWAL])],
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999999.99'],
            'transaction_date' => ['required', 'date', 'before_or_equal:today'],
            'transaction_time' => ['nullable', 'date_format:H:i'],
            'method' => $methodRules,
            'category' => [
                Rule::requiredIf($type === SavingsTransaction::TYPE_WITHDRAWAL),
                'nullable',
                Rule::in(array_keys(SavingsTransaction::CATEGORIES)),
            ],
            'reason' => [
                Rule::requiredIf($type === SavingsTransaction::TYPE_WITHDRAWAL),
                'nullable',
                'string',
                'max:200',
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'idempotency_key' => ['nullable', 'string', 'max:64'],
        ], [
            'amount.gt' => 'Nominal transaksi harus lebih dari nol.',
            'transaction_date.before_or_equal' => 'Tanggal transaksi tidak boleh melewati hari ini.',
            'savings_goal_id.exists' => 'Target tabungan tidak ditemukan atau bukan milik Anda.',
            'category.required' => 'Kategori pengeluaran wajib dipilih untuk penarikan.',
            'reason.required' => 'Alasan pengeluaran wajib diisi untuk penarikan.',
            'method.required' => 'Metode pencatatan wajib dipilih untuk setoran.',
        ], [
            'savings_goal_id' => 'target tabungan',
            'type' => 'jenis transaksi',
            'amount' => 'nominal',
            'transaction_date' => 'tanggal transaksi',
            'transaction_time' => 'waktu transaksi',
            'method' => 'metode pencatatan',
            'category' => 'kategori pengeluaran',
            'reason' => 'alasan pengeluaran',
        ]);

        $validated['transaction_time'] = $validated['transaction_time'] ?? now()->format('H:i');
        $validated['method'] = $validated['method'] ?? SavingsTransaction::METHOD_CASH;

        $goal = $user->savingsGoals()->findOrFail($validated['savings_goal_id']);

        $transaction = $ledger->record($user, $goal, $validated);
        $goal->refresh();

        if ($transaction->wasRecentlyCreated) {
            $this->sendNotifications($user, $goal, $transaction);
        }

        $message = $transaction->type === SavingsTransaction::TYPE_DEPOSIT
            ? 'Setoran berhasil disimpan. Saldo target sekarang '.number_format($goal->balance, 0, ',', '.').' rupiah.'
            : 'Penarikan berhasil disimpan. Saldo target sekarang '.number_format($goal->balance, 0, ',', '.').' rupiah.';

        return redirect()
            ->route('transactions.show', $transaction)
            ->with('success', $message)
            ->with('transaction_result', [
                'type' => $transaction->type,
                'amount' => (float) $transaction->amount,
                'balance' => (float) $goal->balance,
                'goal' => $goal->name,
            ]);
    }

    public function show(SavingsTransaction $savingsTransaction): View
    {
        return view('transactions.show', [
            'transaction' => $savingsTransaction,
            'goal' => $savingsTransaction->savingsGoal,
        ]);
    }

    /**
     * Queue in-app notifications after a new transaction is committed.
     * Failures must never undo an already saved financial record.
     */
    private function sendNotifications(User $user, SavingsGoal $goal, SavingsTransaction $transaction): void
    {
        try {
            if ($user->notify_transactions) {
                $user->notify(new TransactionRecorded($transaction));
            }

            $targetAmount = (float) $goal->target_amount;
            $justCompleted = $goal->status === SavingsGoal::STATUS_COMPLETED
                && (float) $transaction->balance_before < $targetAmount
                && (float) $transaction->balance_after >= $targetAmount;

            if ($justCompleted && $user->notify_goal_completed) {
                $user->notify(new GoalCompleted($goal));
            }
        } catch (\Throwable $exception) {
            report($exception);
        }
    }
}
