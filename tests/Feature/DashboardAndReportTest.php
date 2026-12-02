<?php

namespace Tests\Feature;

use App\Models\SavingsGoal;
use App\Models\SavingsTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAndReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_dashboard_or_reports(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('reports.index'))->assertRedirect(route('login'));
    }

    public function test_dashboard_displays_real_totals_and_recent_data(): void
    {
        $user = User::factory()->create(['name' => 'Budi Santoso']);
        $activeGoal = $this->goalFor($user, ['name' => 'Dana Darurat', 'target_amount' => 1000000]);
        $doneGoal = $this->goalFor($user, [
            'name' => 'Sepeda',
            'target_amount' => 500000,
            'status' => SavingsGoal::STATUS_COMPLETED,
        ]);

        $this->transaction($user, $activeGoal, 'deposit', 750000, 'Setoran gaji');
        $this->transaction($user, $activeGoal, 'withdrawal', 250000, 'Kebutuhan darurat', null, 'lainnya');
        $this->transaction($user, $doneGoal, 'deposit', 500000, 'Lunas sepeda');

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('Budi Santoso')
            ->assertViewHas('totalSavings', 1000000.0)
            ->assertViewHas('totalDeposits', 1250000.0)
            ->assertViewHas('totalWithdrawals', 250000.0)
            ->assertViewHas('totalGoals', 2)
            ->assertViewHas('activeGoals', 1)
            ->assertViewHas('completedGoals', 1)
            ->assertViewHas('cancelledGoals', 0)
            ->assertViewHas('totalTarget', 1500000.0)
            ->assertViewHas('recentTransactions', fn ($transactions) => $transactions->count() === 3)
            ->assertSee('Dana Darurat')
            ->assertSee('Sepeda')
            ->assertSee('750.000');
    }

    public function test_dashboard_chart_is_built_from_database_transactions(): void
    {
        $user = User::factory()->create();
        $goal = $this->goalFor($user);

        $this->transaction($user, $goal, 'deposit', 300000, null, now()->toDateString());
        $this->transaction($user, $goal, 'withdrawal', 100000, null, now()->toDateString(), 'hiburan');

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('monthlyChart', function ($chart) {
                if (count($chart) !== 6) {
                    return false;
                }

                $current = collect($chart)->last();

                return $current['deposit'] === 300000.0 && $current['withdrawal'] === 100000.0;
            })
            ->assertViewHas('chartMax', 300000.0);
    }

    public function test_cancelled_goals_are_excluded_from_active_target_total(): void
    {
        $user = User::factory()->create();
        $this->goalFor($user, ['name' => 'Aktif', 'target_amount' => 1000000]);
        $this->goalFor($user, [
            'name' => 'Batal',
            'target_amount' => 5000000,
            'status' => SavingsGoal::STATUS_CANCELLED,
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('totalGoals', 2)
            ->assertViewHas('activeGoals', 1)
            ->assertViewHas('cancelledGoals', 1)
            ->assertViewHas('totalTarget', 1000000.0)
            ->assertViewHas('recentGoals', fn ($goals) => $goals->count() === 1 && $goals->first()->name === 'Aktif');
    }

    public function test_dashboard_works_for_a_user_without_data(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('totalSavings', 0.0)
            ->assertViewHas('totalGoals', 0)
            ->assertViewHas('recentTransactions', fn ($transactions) => $transactions->isEmpty());
    }

    public function test_report_shows_totals_for_selected_period(): void
    {
        $user = User::factory()->create();
        $goal = $this->goalFor($user);

        $this->transaction($user, $goal, 'deposit', 400000, null, now()->toDateString());
        $this->transaction($user, $goal, 'withdrawal', 100000, null, now()->toDateString(), 'transportasi');
        $this->transaction($user, $goal, 'deposit', 900000, null, now()->subMonths(2)->toDateString());

        $response = $this->actingAs($user)->get(route('reports.index', ['period' => '1m']));

        $response->assertOk()
            ->assertViewHas('totalDeposits', 400000.0)
            ->assertViewHas('totalWithdrawals', 100000.0)
            ->assertViewHas('netPeriod', 300000.0)
            ->assertViewHas('overallDeposits', 1300000.0)
            ->assertViewHas('overallWithdrawals', 100000.0)
            ->assertViewHas('overallBalance', 1200000.0)
            ->assertViewHas('monthly', fn ($monthly) => count($monthly) === 1)
            ->assertViewHas('categoryTotals', function ($totals) {
                return $totals->count() === 1
                    && $totals->first()['label'] === 'Transportasi'
                    && $totals->first()['total'] === 100000.0;
            });
    }

    public function test_report_supports_custom_period(): void
    {
        $user = User::factory()->create();
        $goal = $this->goalFor($user);

        $this->transaction($user, $goal, 'deposit', 200000, null, '2026-01-15');
        $this->transaction($user, $goal, 'deposit', 300000, null, '2026-02-15');
        $this->transaction($user, $goal, 'deposit', 400000, null, '2026-03-15');

        $response = $this->actingAs($user)->get(route('reports.index', [
            'period' => 'custom',
            'start_date' => '2026-01-01',
            'end_date' => '2026-02-28',
        ]));

        $response->assertOk()
            ->assertViewHas('period', 'custom')
            ->assertViewHas('totalDeposits', 500000.0)
            ->assertViewHas('netPeriod', 500000.0);
    }

    public function test_report_rejects_invalid_period(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('reports.index'))
            ->get(route('reports.index', ['period' => 'unknown']))
            ->assertSessionHasErrors('period');
    }

    public function test_reports_only_include_the_authenticated_users_transactions(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $userGoal = $this->goalFor($user);
        $otherGoal = $this->goalFor($other);

        $this->transaction($user, $userGoal, 'deposit', 250000);
        $this->transaction($other, $otherGoal, 'deposit', 900000);

        $this->actingAs($user)
            ->get(route('reports.index', ['period' => '1m']))
            ->assertOk()
            ->assertViewHas('totalDeposits', 250000.0)
            ->assertViewHas('overallBalance', 250000.0);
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

    private function transaction(
        User $user,
        SavingsGoal $goal,
        string $type,
        float $amount,
        ?string $description = null,
        ?string $date = null,
        string $category = 'lainnya',
    ): SavingsTransaction {
        return SavingsTransaction::create([
            'user_id' => $user->id,
            'savings_goal_id' => $goal->id,
            'type' => $type,
            'amount' => $amount,
            'category' => $type === SavingsTransaction::TYPE_DEPOSIT ? 'setoran' : $category,
            'reason' => $type === SavingsTransaction::TYPE_WITHDRAWAL ? $description : null,
            'method' => SavingsTransaction::METHOD_CASH,
            'description' => $description,
            'transaction_date' => $date ?? now()->toDateString(),
            'transaction_time' => '10:00:00',
        ]);
    }
}
