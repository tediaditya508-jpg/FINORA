<?php

namespace App\Notifications;

use App\Models\SavingsGoal;
use App\Support\Currency;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class GoalCompleted extends Notification
{
    use Queueable;

    public function __construct(public SavingsGoal $goal)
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
        return [
            'title' => 'Target tabungan tercapai',
            'message' => 'Selamat! Target "'.$this->goal->name.'" senilai '
                .Currency::format((float) $this->goal->target_amount).' sudah tercapai.',
            'type' => 'goal_completed',
            'goal' => $this->goal->name,
            'goal_id' => $this->goal->getKey(),
            'url' => route('savings-goals.show', $this->goal),
        ];
    }
}
