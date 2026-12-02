<?php

namespace Tests\Feature;

use App\Models\SavingsGoal;
use App\Models\SavingsTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class SavingsTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_transaction_pages(): void
    {
        $user = User::factory()->create();
        $this->goalFor($user);

        $this->actingAs($user)->get(route('transactions.index'))->assertOk();
        $this->actingAs($user)->get(route('transactions.create'))->assertOk();
    }

    public function test_deposit_increases_goal_balance_and_stores_snapshots(): void
    {
        $user = User::factory()->create();
        $goal = $this->goalFor($user, ['target_amount' => 1000000]);

        $response = $this->actingAs($user)->post(route('transactions.store'), [
            'savings_goal_id' => $goal->id,
            'type' => SavingsTransaction::TYPE_DEPOSIT,
            'amount' => 250000,
            'transaction_date' => now()->toDateString(),
            'transaction_time' => '14:30',
            'method' => SavingsTransaction::METHOD_TRANSFER,
            'description' => 'Setoran pertama',
            'idempotency_key' => (string) Str::uuid(),
        ]);

        $transaction = SavingsTransaction::firstOrFail();

        $response->assertRedirect(route('transactions.show', $transaction));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('savings_transactions', [
            'user_id' => $user->id,
            'savings_goal_id' => $goal->id,
            'type' => SavingsTransaction::TYPE_DEPOSIT,
            'amount' => 250000,
            'method' => SavingsTransaction::METHOD_TRANSFER,
            'category' => 'setoran',
            'balance_before' => 0,
            'balance_after' => 250000,
        ]);

        $this->assertSame(250000.0, $goal->fresh()->balance);
        $this->assertSame(SavingsGoal::STATUS_ACTIVE, $goal->fresh()->status);
    }

    public function test_goal_is_marked_completed_when_target_is_reached(): void
    {
        $user = User::factory()->create();
        $goal = $this->goalFor($user, ['target_amount' => 100000]);

        $this->actingAs($user)->post(route('transactions.store'), [
            'savings_goal_id' => $goal->id,
            'type' => SavingsTransaction::TYPE_DEPOSIT,
            'amount' => 100000,
            'transaction_date' => now()->toDateString(),
            'method' => SavingsTransaction::METHOD_CASH,
        ])->assertSessionHasNoErrors();

        $goal->refresh();

        $this->assertSame(100000.0, $goal->balance);
        $this->assertSame(SavingsGoal::STATUS_COMPLETED, $goal->status);
        $this->assertSame('Tercapai', $goal->display_status_label);
    }

    public function test_withdrawal_decreases_balance_and_persists_category_and_reason(): void
    {
        $user = User::factory()->create();
        $goal = $this->goalFor($user);
        $this->deposit($user, $goal, 500000);

        $response = $this->actingAs($user)->post(route('transactions.store'), [
            'savings_goal_id' => $goal->id,
            'type' => SavingsTransaction::TYPE_WITHDRAWAL,
            'amount' => 200000,
            'transaction_date' => now()->toDateString(),
            'transaction_time' => '09:15',
            'category' => 'makanan_minuman',
            'reason' => 'Makan siang keluarga',
            'description' => 'Kebutuhan mendesak',
            'method' => SavingsTransaction::METHOD_CASH,
        ]);

        $transaction = SavingsTransaction::where('type', SavingsTransaction::TYPE_WITHDRAWAL)->firstOrFail();

        $response->assertRedirect(route('transactions.show', $transaction));

        $this->assertSame(300000.0, $goal->fresh()->balance);

        $this->assertDatabaseHas('savings_transactions', [
            'id' => $transaction->id,
            'category' => 'makanan_minuman',
            'reason' => 'Makan siang keluarga',
            'balance_before' => 500000,
            'balance_after' => 300000,
        ]);

        $this->assertSame('Makanan dan minuman', $transaction->category_label);
        $this->assertSame('Makan siang keluarga', $transaction->reason);

        // The reason must remain visible on the detail page.
        $this->actingAs($user)
            ->get(route('transactions.show', $transaction))
            ->assertOk()
            ->assertSee('Makan siang keluarga')
            ->assertSee('Makanan dan minuman')
            ->assertSee('Rp 200.000');
    }

    public function test_withdrawal_cannot_exceed_available_balance(): void
    {
        $user = User::factory()->create();
        $goal = $this->goalFor($user);
        $this->deposit($user, $goal, 100000);

        $response = $this->actingAs($user)
            ->from(route('transactions.create'))
            ->post(route('transactions.store'), [
                'savings_goal_id' => $goal->id,
                'type' => SavingsTransaction::TYPE_WITHDRAWAL,
                'amount' => 100001,
                'transaction_date' => now()->toDateString(),
                'category' => 'hiburan',
                'reason' => 'Nonton',
            ]);

        $response->assertRedirect(route('transactions.create'));
        $response->assertSessionHasErrors('amount');

        $this->assertSame(100000.0, $goal->fresh()->balance);
        $this->assertSame(1, $goal->transactions()->count());
    }

    public function test_withdrawal_requires_category_and_reason(): void
    {
        $user = User::factory()->create();
        $goal = $this->goalFor($user);
        $this->deposit($user, $goal, 100000);

        $this->actingAs($user)
            ->from(route('transactions.create'))
            ->post(route('transactions.store'), [
                'savings_goal_id' => $goal->id,
                'type' => SavingsTransaction::TYPE_WITHDRAWAL,
                'amount' => 50000,
                'transaction_date' => now()->toDateString(),
            ])
            ->assertSessionHasErrors(['category', 'reason']);

        $this->assertSame(100000.0, $goal->fresh()->balance);
    }

    public function test_deposit_requires_a_method(): void
    {
        $user = User::factory()->create();
        $goal = $this->goalFor($user);

        $this->actingAs($user)
            ->from(route('transactions.create'))
            ->post(route('transactions.store'), [
                'savings_goal_id' => $goal->id,
                'type' => SavingsTransaction::TYPE_DEPOSIT,
                'amount' => 50000,
                'transaction_date' => now()->toDateString(),
            ])
            ->assertSessionHasErrors('method');

        $this->assertDatabaseCount('savings_transactions', 0);
    }

    public function test_amount_must_be_greater_than_zero(): void
    {
        $user = User::factory()->create();
        $goal = $this->goalFor($user);

        foreach ([0, -5000] as $amount) {
            $this->actingAs($user)
                ->from(route('transactions.create'))
                ->post(route('transactions.store'), [
                    'savings_goal_id' => $goal->id,
                    'type' => SavingsTransaction::TYPE_DEPOSIT,
                    'amount' => $amount,
                    'transaction_date' => now()->toDateString(),
                    'method' => SavingsTransaction::METHOD_CASH,
                ])
                ->assertSessionHasErrors('amount');
        }

        $this->assertDatabaseCount('savings_transactions', 0);
    }

    public function test_duplicate_submission_is_prevented_by_idempotency_key(): void
    {
        $user = User::factory()->create();
        $goal = $this->goalFor($user);
        $key = (string) Str::uuid();

        $payload = [
            'savings_goal_id' => $goal->id,
            'type' => SavingsTransaction::TYPE_DEPOSIT,
            'amount' => 150000,
            'transaction_date' => now()->toDateString(),
            'method' => SavingsTransaction::METHOD_CASH,
            'idempotency_key' => $key,
        ];

        $this->actingAs($user)->post(route('transactions.store'), $payload)->assertSessionHasNoErrors();
        $this->actingAs($user)->post(route('transactions.store'), $payload)->assertSessionHasNoErrors();

        $this->assertDatabaseCount('savings_transactions', 1);
        $this->assertSame(150000.0, $goal->fresh()->balance);
    }

    public function test_cancelled_goal_rejects_new_transactions(): void
    {
        $user = User::factory()->create();
        $goal = $this->goalFor($user, ['status' => SavingsGoal::STATUS_CANCELLED]);

        $this->actingAs($user)
            ->from(route('transactions.create'))
            ->post(route('transactions.store'), [
                'savings_goal_id' => $goal->id,
                'type' => SavingsTransaction::TYPE_DEPOSIT,
                'amount' => 100000,
                'transaction_date' => now()->toDateString(),
                'method' => SavingsTransaction::METHOD_CASH,
            ])
            ->assertSessionHasErrors('savings_goal_id');

        $this->assertDatabaseCount('savings_transactions', 0);
    }

    public function test_user_cannot_record_transaction_for_another_users_goal(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $goal = $this->goalFor($owner);

        $this->actingAs($intruder)
            ->from(route('transactions.create'))
            ->post(route('transactions.store'), [
                'savings_goal_id' => $goal->id,
                'type' => SavingsTransaction::TYPE_DEPOSIT,
                'amount' => 100000,
                'transaction_date' => now()->toDateString(),
                'method' => SavingsTransaction::METHOD_CASH,
            ])
            ->assertSessionHasErrors('savings_goal_id');

        $this->assertDatabaseCount('savings_transactions', 0);
    }

    public function test_user_cannot_view_another_users_transaction(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $goal = $this->goalFor($owner);
        $transaction = $this->deposit($owner, $goal, 100000);

        $this->actingAs($intruder)
            ->get(route('transactions.show', $transaction))
            ->assertNotFound();
    }

    public function test_transactions_can_be_filtered_by_type_search_and_date(): void
    {
        $user = User::factory()->create();
        $goal = $this->goalFor($user, ['name' => 'Dana Pendidikan']);

        $this->deposit($user, $goal, 300000, now()->subDays(10), 'Setoran mingguan');
        $this->deposit($user, $goal, 200000, now(), 'Bonus');
        $this->withdraw($user, $goal, 100000, now(), 'Biaya buku', 'pendidikan');

        $this->actingAs($user)
            ->get(route('transactions.index', ['type' => SavingsTransaction::TYPE_DEPOSIT]))
            ->assertOk()
            ->assertViewHas('filteredDeposits', 500000.0)
            ->assertViewHas('filteredWithdrawals', 0.0)
            ->assertSee('Setoran mingguan')
            ->assertDontSee('Biaya buku');

        $this->actingAs($user)
            ->get(route('transactions.index', ['search' => 'Dana Pendidikan']))
            ->assertOk()
            ->assertViewHas('transactions', fn ($transactions) => $transactions->total() === 3);

        $this->actingAs($user)
            ->get(route('transactions.index', [
                'date_from' => now()->subDays(2)->toDateString(),
                'date_to' => now()->toDateString(),
            ]))
            ->assertOk()
            ->assertViewHas('filteredDeposits', 200000.0)
            ->assertViewHas('filteredWithdrawals', 100000.0);
    }

    public function test_transactions_can_be_filtered_by_category_and_reason(): void
    {
        $user = User::factory()->create();
        $goal = $this->goalFor($user);

        $this->withdraw($user, $goal, 50000, now(), 'Makan siang', 'makanan_minuman');
        $this->withdraw($user, $goal, 30000, now(), 'Bensin motor', 'transportasi');

        $this->actingAs($user)
            ->get(route('transactions.index', ['category' => 'transportasi']))
            ->assertOk()
            ->assertViewHas('transactions', fn ($transactions) => $transactions->total() === 1)
            ->assertSee('Bensin motor')
            ->assertDontSee('Makan siang');

        $this->actingAs($user)
            ->get(route('transactions.index', ['search' => 'Bensin']))
            ->assertOk()
            ->assertViewHas('transactions', fn ($transactions) => $transactions->total() === 1);
    }

    public function test_invalid_filter_dates_are_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('transactions.index'))
            ->get(route('transactions.index', [
                'date_from' => now()->toDateString(),
                'date_to' => now()->subDays(3)->toDateString(),
            ]))
            ->assertSessionHasErrors('date_to');
    }

    public function test_transaction_history_persists_after_logout_and_login(): void
    {
        $user = User::factory()->create();
        $goal = $this->goalFor($user);

        $this->actingAs($user)->post(route('transactions.store'), [
            'savings_goal_id' => $goal->id,
            'type' => SavingsTransaction::TYPE_DEPOSIT,
            'amount' => 175000,
            'transaction_date' => now()->toDateString(),
            'method' => SavingsTransaction::METHOD_TRANSFER,
            'description' => 'Setoran yang harus tetap ada',
        ])->assertSessionHasNoErrors();

        $this->post(route('logout'))->assertRedirect('/');

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->get(route('transactions.index'))
            ->assertOk()
            ->assertSee('Setoran yang harus tetap ada');

        $this->assertDatabaseCount('savings_transactions', 1);
    }

    private function goalFor(User $user, array $attributes = []): SavingsGoal
    {
        return $user->savingsGoals()->create(array_merge([
            'name' => 'Target Tabungan',
            'description' => null,
            'target_amount' => 10000000,
            'target_date' => now()->addMonths(3)->toDateString(),
            'status' => SavingsGoal::STATUS_ACTIVE,
        ], $attributes));
    }

    private function deposit(
        User $user,
        SavingsGoal $goal,
        float $amount,
        ?\DateTimeInterface $date = null,
        ?string $description = null,
    ): SavingsTransaction {
        return SavingsTransaction::create([
            'user_id' => $user->id,
            'savings_goal_id' => $goal->id,
            'type' => SavingsTransaction::TYPE_DEPOSIT,
            'amount' => $amount,
            'category' => 'setoran',
            'method' => SavingsTransaction::METHOD_CASH,
            'description' => $description,
            'transaction_date' => ($date ?? now())->format('Y-m-d'),
            'transaction_time' => '10:00:00',
        ]);
    }

    private function withdraw(
        User $user,
        SavingsGoal $goal,
        float $amount,
        ?\DateTimeInterface $date = null,
        ?string $reason = null,
        string $category = 'lainnya',
    ): SavingsTransaction {
        return SavingsTransaction::create([
            'user_id' => $user->id,
            'savings_goal_id' => $goal->id,
            'type' => SavingsTransaction::TYPE_WITHDRAWAL,
            'amount' => $amount,
            'category' => $category,
            'reason' => $reason,
            'method' => SavingsTransaction::METHOD_CASH,
            'transaction_date' => ($date ?? now())->format('Y-m-d'),
            'transaction_time' => '10:00:00',
        ]);
    }
}
