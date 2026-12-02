<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class SavingsGoal extends Model
{
    public const STATUS_ACTIVE = 'active';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    public const PRIORITY_LOW = 'low';

    public const PRIORITY_MEDIUM = 'medium';

    public const PRIORITY_HIGH = 'high';

    /**
     * Icon choices that are available in the target form.
     */
    public const ICONS = [
        'target' => 'Target',
        'laptop' => 'Laptop',
        'phone' => 'Ponsel',
        'education' => 'Pendidikan',
        'home' => 'Rumah',
        'car' => 'Kendaraan',
        'plane' => 'Liburan',
        'emergency' => 'Darurat',
        'gift' => 'Hadiah',
        'camera' => 'Kamera',
        'bike' => 'Sepeda',
        'heart' => 'Impian',
    ];

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'icon',
        'image_path',
        'target_amount',
        'start_date',
        'target_date',
        'priority',
        'status',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'target_amount' => 'decimal:2',
            'start_date' => 'date',
            'target_date' => 'date',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(SavingsTransaction::class);
    }

    /**
     * Eager load the totals used to calculate a goal balance in one query.
     */
    public function scopeWithBalance(Builder $query): Builder
    {
        return $query
            ->withSum(['transactions as total_deposits' => fn (Builder $query) => $query->where('type', 'deposit')], 'amount')
            ->withSum(['transactions as total_withdrawals' => fn (Builder $query) => $query->where('type', 'withdrawal')], 'amount');
    }

    public function getTotalDepositsAttribute(): float
    {
        if (array_key_exists('total_deposits', $this->attributes)) {
            return (float) $this->attributes['total_deposits'];
        }

        return (float) $this->transactions()->where('type', 'deposit')->sum('amount');
    }

    public function getTotalWithdrawalsAttribute(): float
    {
        if (array_key_exists('total_withdrawals', $this->attributes)) {
            return (float) $this->attributes['total_withdrawals'];
        }

        return (float) $this->transactions()->where('type', 'withdrawal')->sum('amount');
    }

    public function getDepositCountAttribute(): int
    {
        return $this->transactions()->where('type', 'deposit')->count();
    }

    public function getWithdrawalCountAttribute(): int
    {
        return $this->transactions()->where('type', 'withdrawal')->count();
    }

    public function getBalanceAttribute(): float
    {
        return round($this->total_deposits - $this->total_withdrawals, 2);
    }

    public function getRemainingAmountAttribute(): float
    {
        return max(0, round((float) $this->target_amount - $this->balance, 2));
    }

    public function getProgressPercentageAttribute(): float
    {
        $target = (float) $this->target_amount;

        if ($target <= 0) {
            return 0;
        }

        return round(min(100, ($this->balance / $target) * 100), 1);
    }

    /**
     * Average amount of a single deposit, used for target estimates.
     */
    public function getAverageDepositAttribute(): float
    {
        $count = $this->deposit_count;

        return $count > 0 ? round($this->total_deposits / $count, 2) : 0;
    }

    public function getIsCancelledAttribute(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    public function getIsOverdueAttribute(): bool
    {
        return ! in_array($this->status, [self::STATUS_COMPLETED, self::STATUS_CANCELLED], true)
            && $this->target_date !== null
            && $this->target_date->lt(today());
    }

    public function getDisplayStatusAttribute(): string
    {
        if ($this->status === self::STATUS_CANCELLED) {
            return self::STATUS_CANCELLED;
        }

        if ($this->status === self::STATUS_COMPLETED || ($this->target_amount > 0 && $this->balance >= (float) $this->target_amount)) {
            return self::STATUS_COMPLETED;
        }

        return $this->is_overdue ? 'overdue' : self::STATUS_ACTIVE;
    }

    public function getDisplayStatusLabelAttribute(): string
    {
        return match ($this->display_status) {
            self::STATUS_COMPLETED => 'Tercapai',
            self::STATUS_CANCELLED => 'Dibatalkan',
            'overdue' => 'Terlambat',
            default => 'Berjalan',
        };
    }

    public function getPriorityLabelAttribute(): string
    {
        return match ($this->priority) {
            self::PRIORITY_HIGH => 'Tinggi',
            self::PRIORITY_LOW => 'Rendah',
            default => 'Sedang',
        };
    }

    public function getIconNameAttribute(): string
    {
        return array_key_exists((string) $this->icon, self::ICONS) ? (string) $this->icon : 'target';
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        return Storage::disk('public')->url($this->image_path);
    }

    public function getDaysRemainingAttribute(): ?int
    {
        if ($this->target_date === null || $this->is_cancelled) {
            return null;
        }

        return (int) round((today()->startOfDay()->timestamp - $this->target_date->startOfDay()->timestamp) / 86400) * -1;
    }

    /**
     * Estimate the completion date from net savings accumulated since the first activity.
     */
    public function getEstimatedCompletionDateAttribute(): ?CarbonImmutable
    {
        if ($this->is_cancelled) {
            return null;
        }

        if ($this->remaining_amount <= 0) {
            return CarbonImmutable::today();
        }

        $firstDate = $this->transactions()->min('transaction_date');
        $start = $firstDate
            ? CarbonImmutable::parse($firstDate)
            : CarbonImmutable::parse($this->start_date ?? $this->created_at ?? now());

        $daysElapsed = max(1, (int) round((CarbonImmutable::today()->startOfDay()->timestamp - $start->startOfDay()->timestamp) / 86400) + 1);
        $net = $this->balance;

        if ($net <= 0) {
            return null;
        }

        $dailyRate = $net / $daysElapsed;

        if ($dailyRate <= 0) {
            return null;
        }

        $daysNeeded = (int) ceil($this->remaining_amount / $dailyRate);

        return CarbonImmutable::today()->addDays($daysNeeded);
    }

    public function getEstimatedDaysRemainingAttribute(): ?int
    {
        $estimated = $this->estimated_completion_date;

        return $estimated
            ? (int) round(($estimated->startOfDay()->timestamp - CarbonImmutable::today()->startOfDay()->timestamp) / 86400)
            : null;
    }

    /**
     * Keep the stored status aligned with the current balance.
     */
    public function syncStatus(): void
    {
        if ($this->status === self::STATUS_CANCELLED) {
            return;
        }

        $target = (float) $this->target_amount;
        $status = $target > 0 && $this->balance >= $target
            ? self::STATUS_COMPLETED
            : self::STATUS_ACTIVE;

        if ($this->status !== $status) {
            $this->forceFill(['status' => $status])->save();
        }
    }
}
