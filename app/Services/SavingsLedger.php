<?php

namespace App\Services;

use App\Models\SavingsGoal;
use App\Models\SavingsTransaction;
use App\Models\User;
use App\Support\Currency;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SavingsLedger
{
    /**
     * Record a deposit or withdrawal and update the goal balance safely.
     *
     * @param  array{
     *     type: string,
     *     amount: numeric,
     *     transaction_date: string,
     *     transaction_time?: string|null,
     *     method?: string|null,
     *     category?: string|null,
     *     reason?: string|null,
     *     description?: string|null,
     *     idempotency_key?: string|null
     * }  $attributes
     *
     * @throws ValidationException
     */
    public function record(User $user, SavingsGoal $goal, array $attributes): SavingsTransaction
    {
        $idempotencyKey = isset($attributes['idempotency_key'])
            ? trim((string) $attributes['idempotency_key'])
            : null;

        if ($idempotencyKey !== null && $idempotencyKey !== '') {
            $existing = SavingsTransaction::query()
                ->where('user_id', $user->getKey())
                ->where('idempotency_key', $idempotencyKey)
                ->first();

            if ($existing) {
                return $existing;
            }
        }

        try {
            return DB::transaction(function () use ($user, $goal, $attributes, $idempotencyKey) {
                $lockedGoal = SavingsGoal::query()
                    ->whereKey($goal->getKey())
                    ->where('user_id', $user->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedGoal->status === SavingsGoal::STATUS_CANCELLED) {
                    throw ValidationException::withMessages([
                        'savings_goal_id' => 'Target ini sudah dibatalkan sehingga tidak dapat menerima transaksi baru.',
                    ]);
                }

                $amount = round((float) $attributes['amount'], 2);
                $type = $attributes['type'];

                if ($amount <= 0) {
                    throw ValidationException::withMessages([
                        'amount' => 'Nominal transaksi harus lebih dari nol.',
                    ]);
                }

                $deposits = (float) $lockedGoal->transactions()->where('type', SavingsTransaction::TYPE_DEPOSIT)->sum('amount');
                $withdrawals = (float) $lockedGoal->transactions()->where('type', SavingsTransaction::TYPE_WITHDRAWAL)->sum('amount');
                $balance = round($deposits - $withdrawals, 2);

                if ($type === SavingsTransaction::TYPE_WITHDRAWAL && $amount > $balance) {
                    throw ValidationException::withMessages([
                        'amount' => 'Penarikan melebihi saldo target. Saldo tersedia: '.Currency::format($balance).'.',
                    ]);
                }

                $newBalance = $type === SavingsTransaction::TYPE_DEPOSIT
                    ? round($balance + $amount, 2)
                    : round($balance - $amount, 2);

                $transaction = $lockedGoal->transactions()->create([
                    'user_id' => $user->getKey(),
                    'type' => $type,
                    'amount' => $amount,
                    'category' => $type === SavingsTransaction::TYPE_WITHDRAWAL
                        ? ($attributes['category'] ?? 'lainnya')
                        : 'setoran',
                    'reason' => $type === SavingsTransaction::TYPE_WITHDRAWAL
                        ? ($attributes['reason'] ?? null)
                        : null,
                    'method' => $attributes['method'] ?? SavingsTransaction::METHOD_OTHER,
                    'description' => $attributes['description'] ?? null,
                    'transaction_date' => $attributes['transaction_date'],
                    'transaction_time' => $attributes['transaction_time'] ?? now()->format('H:i:s'),
                    'balance_before' => $balance,
                    'balance_after' => $newBalance,
                    'idempotency_key' => $idempotencyKey ?: null,
                ]);

                $targetAmount = (float) $lockedGoal->target_amount;
                $newStatus = $targetAmount > 0 && $newBalance >= $targetAmount
                    ? SavingsGoal::STATUS_COMPLETED
                    : SavingsGoal::STATUS_ACTIVE;

                if ($lockedGoal->status !== $newStatus) {
                    $lockedGoal->forceFill(['status' => $newStatus])->save();
                }

                return $transaction;
            });
        } catch (QueryException $exception) {
            // A concurrent request may have inserted the same idempotency key first.
            if ($idempotencyKey) {
                $existing = SavingsTransaction::query()
                    ->where('user_id', $user->getKey())
                    ->where('idempotency_key', $idempotencyKey)
                    ->first();

                if ($existing) {
                    return $existing;
                }
            }

            throw $exception;
        }
    }
}
