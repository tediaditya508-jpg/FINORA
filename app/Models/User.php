<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar_path',
        'dashboard_period',
        'notify_transactions',
        'notify_goal_completed',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Default attribute values so a freshly instantiated user behaves like
     * one loaded from the database, even before the row is refreshed.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'dashboard_period' => '30d',
        'notify_transactions' => true,
        'notify_goal_completed' => true,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'notify_transactions' => 'boolean',
            'notify_goal_completed' => 'boolean',
        ];
    }

    public function savingsGoals(): HasMany
    {
        return $this->hasMany(SavingsGoal::class);
    }

    public function savingsTransactions(): HasMany
    {
        return $this->hasMany(SavingsTransaction::class);
    }

    /**
     * Public URL for the uploaded avatar, or null when the user has none.
     */
    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatar_path ? Storage::disk('public')->url($this->avatar_path) : null;
    }

    /**
     * Up to two initials used as the avatar fallback.
     */
    public function getInitialsAttribute(): string
    {
        return Str::of($this->name ?? 'FINORA')
            ->explode(' ')
            ->filter()
            ->take(2)
            ->map(fn ($part) => Str::upper(Str::substr($part, 0, 1)))
            ->implode('') ?: 'F';
    }

    /**
     * Persisted dashboard period, falling back to a sane default.
     */
    public function getDashboardPeriodAttribute(?string $value): string
    {
        return in_array($value, ['7d', '30d', '3m', '1y'], true) ? $value : '30d';
    }
}
