<?php

namespace App\Notifications;

use App\Models\SavingsTransaction;
use App\Support\Currency;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TransactionRecorded extends Notification
{
    use Queueable;

    public function __construct(public SavingsTransaction $transaction)
    {
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $transaction = $this->transaction->loadMissing('savingsGoal');
        $isDeposit = $transaction->type === SavingsTransaction::TYPE_DEPOSIT;

        return [
            'title' => $isDeposit ? 'Setoran berhasil dicatat' : 'Penarikan berhasil dicatat',
            'message' => ($isDeposit ? 'Setoran ' : 'Penarikan ').Currency::format((float) $transaction->amount)
                .' pada target '.($transaction->savingsGoal?->name ?? 'tabungan').'.',
            'type' => $transaction->type,
            'amount' => (float) $transaction->amount,
            'goal' => $transaction->savingsGoal?->name,
            'goal_id' => $transaction->savings_goal_id,
            'transaction_id' => $transaction->getKey(),
            'url' => route('transactions.show', $transaction),
        ];
    }
}
