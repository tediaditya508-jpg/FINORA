<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SavingsTransaction extends Model
{
    public const TYPE_DEPOSIT = 'deposit';

    public const TYPE_WITHDRAWAL = 'withdrawal';

    public const METHOD_CASH = 'cash';

    public const METHOD_TRANSFER = 'transfer';

    public const METHOD_OTHER = 'other';

    /**
     * Withdrawal categories. The keys are stored in the database so labels can change safely.
     */
    public const CATEGORIES = [
        'jajan' => 'Jajan',
        'makanan_minuman' => 'Makanan dan minuman',
        'transportasi' => 'Transportasi',
        'pendidikan' => 'Pendidikan',
        'kebutuhan_pribadi' => 'Kebutuhan pribadi',
        'hiburan' => 'Hiburan',
        'lainnya' => 'Kebutuhan lainnya',
    ];

    public const METHODS = [
        self::METHOD_CASH => 'Tunai',
        self::METHOD_TRANSFER => 'Transfer',
        self::METHOD_OTHER => 'Lainnya',
    ];

    public const REASON_SUGGESTIONS = [
        'Membeli makanan dan minuman',
        'Membeli jajan',
        'Ongkos transportasi',
        'Membeli buku atau alat belajar',
        'Kebutuhan pribadi',
        'Menonton atau hiburan',
        'Kebutuhan darurat',
        'Kebutuhan rumah tangga',
    ];

    protected $fillable = [
        'user_id',
        'savings_goal_id',
        'type',
        'amount',
        'category',
        'reason',
        'method',
        'description',
        'transaction_date',
        'transaction_time',
        'balance_before',
        'balance_after',
        'idempotency_key',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'balance_before' => 'decimal:2',
            'balance_after' => 'decimal:2',
            'transaction_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function savingsGoal(): BelongsTo
    {
        return $this->belongsTo(SavingsGoal::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->type === self::TYPE_DEPOSIT ? 'Setoran' : 'Penarikan';
    }

    public function getCategoryLabelAttribute(): string
    {
        if ($this->type === self::TYPE_DEPOSIT) {
            return 'Setoran';
        }

        return self::CATEGORIES[$this->category] ?? 'Kebutuhan lainnya';
    }

    public function getMethodLabelAttribute(): ?string
    {
        if (! $this->method) {
            return null;
        }

        return self::METHODS[$this->method] ?? 'Lainnya';
    }

    public function getOccurredAtAttribute(): CarbonImmutable
    {
        $time = $this->transaction_time ?: '00:00:00';

        return CarbonImmutable::parse($this->transaction_date->format('Y-m-d').' '.$time);
    }

    public function getFormattedOccurredAtAttribute(): string
    {
        return $this->occurred_at->locale('id')->translatedFormat('d F Y, H:i').' WIB';
    }

    public function getSignedAmountAttribute(): float
    {
        return $this->type === self::TYPE_DEPOSIT ? (float) $this->amount : -(float) $this->amount;
    }
}
