<?php

namespace Tests\Feature;

use App\Models\SavingsGoal;
use App\Models\SavingsTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SavingsGoalTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('savings-goals.index'))->assertRedirect(route('login'));
        $this->get(route('savings-goals.create'))->assertRedirect(route('login'));
    }

    public function test_user_can_view_savings_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('savings-goals.index'))->assertOk();
        $this->actingAs($user)->get(route('savings-goals.create'))->assertOk();
    }

    public function test_user_can_create_a_savings_goal(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('savings-goals.store'), [
            'name' => 'Dana Darurat',
            'description' => 'Enam bulan biaya hidup.',
            'target_amount' => 15000000,
            'start_date' => now()->toDateString(),
            'target_date' => now()->addMonths(6)->toDateString(),
            'priority' => SavingsGoal::PRIORITY_HIGH,
            'icon' => 'emergency',
        ]);

        $goal = SavingsGoal::firstOrFail();

        $response->assertRedirect(route('savings-goals.show', $goal));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('savings_goals', [
            'user_id' => $user->id,
            'name' => 'Dana Darurat',
            'target_amount' => 15000000,
            'status' => SavingsGoal::STATUS_ACTIVE,
            'priority' => SavingsGoal::PRIORITY_HIGH,
            'icon' => 'emergency',
        ]);

        $this->assertSame(now()->toDateString(), $goal->start_date->toDateString());
    }

    public function test_goal_defaults_are_applied_when_optional_fields_are_omitted(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('savings-goals.store'), [
            'name' => 'Laptop Baru',
            'target_amount' => 9000000,
        ])->assertSessionHasNoErrors();

        $goal = SavingsGoal::firstOrFail();

        $this->assertSame('target', $goal->icon);
        $this->assertSame(SavingsGoal::PRIORITY_MEDIUM, $goal->priority);
        $this->assertNotNull($goal->start_date);
        $this->assertSame(today()->toDateString(), $goal->start_date->toDateString());
    }

    public function test_user_can_upload_a_goal_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $this->actingAs($user)->post(route('savings-goals.store'), [
            'name' => 'Liburan',
            'target_amount' => 5000000,
            'image' => UploadedFile::fake()->image('liburan.jpg', 800, 600)->size(400),
        ])->assertSessionHasNoErrors();

        $goal = SavingsGoal::firstOrFail();

        $this->assertNotNull($goal->image_path);
        Storage::disk('public')->assertExists($goal->image_path);
    }

    public function test_savings_goal_validation_rejects_invalid_input(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('savings-goals.create'))
            ->post(route('savings-goals.store'), [
                'name' => '',
                'target_amount' => 0,
                'start_date' => now()->toDateString(),
                'target_date' => now()->subDay()->toDateString(),
                'priority' => 'urgent',
                'icon' => 'unknown-icon',
            ])
            ->assertSessionHasErrors(['name', 'target_amount', 'target_date', 'priority', 'icon']);

        $this->assertDatabaseCount('savings_goals', 0);
    }

    public function test_user_can_view_their_goal_detail_with_analytics(): void
    {
        $user = User::factory()->create();
        $goal = $this->goalFor($user, ['name' => 'Laptop Baru', 'target_amount' => 1000000]);

        $this->transaction($user, $goal, SavingsTransaction::TYPE_DEPOSIT, 250000, now()->subDays(2));
        $this->transaction($user, $goal, SavingsTransaction::TYPE_DEPOSIT, 250000, now()->subDay());

        $this->actingAs($user)
            ->get(route('savings-goals.show', $goal))
            ->assertOk()
            ->assertSee('Laptop Baru')
            ->assertViewHas('averageDeposit', 250000.0)
            ->assertViewHas('depositCount', 2)
            ->assertViewHas('withdrawalCount', 0);

        $goal->refresh();

        $this->assertSame(500000.0, $goal->balance);
        $this->assertSame(50.0, $goal->progress_percentage);
        $this->assertSame(500000.0, $goal->remaining_amount);
    }

    public function test_progress_percentage_is_capped_at_one_hundred(): void
    {
        $user = User::factory()->create();
        $goal = $this->goalFor($user, ['target_amount' => 100000]);

        $this->transaction($user, $goal, SavingsTransaction::TYPE_DEPOSIT, 150000);

        $this->assertSame(150000.0, $goal->fresh()->balance);
        $this->assertSame(100.0, $goal->fresh()->progress_percentage);
        $this->assertSame(0.0, $goal->fresh()->remaining_amount);
    }

    public function test_user_cannot_view_another_users_goal(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $goal = $this->goalFor($owner);

        $this->actingAs($intruder)
            ->get(route('savings-goals.show', $goal))
            ->assertNotFound();

        $this->actingAs($intruder)
            ->get(route('savings-goals.edit', $goal))
            ->assertNotFound();

        $this->actingAs($intruder)
            ->patch(route('savings-goals.update', $goal), [
                'name' => 'Hijacked',
                'target_amount' => 1,
            ])
            ->assertNotFound();

        $this->actingAs($intruder)
            ->delete(route('savings-goals.destroy', $goal))
            ->assertNotFound();

        $this->actingAs($intruder)
            ->post(route('savings-goals.cancel', $goal))
            ->assertNotFound();

        $this->actingAs($intruder)
            ->post(route('savings-goals.reactivate', $goal))
            ->assertNotFound();
    }

    public function test_user_can_update_their_goal(): void
    {
        $user = User::factory()->create();
        $goal = $this->goalFor($user, ['name' => 'Liburan', 'target_amount' => 5000000]);

        $response = $this->actingAs($user)->patch(route('savings-goals.update', $goal), [
            'name' => 'Liburan Bali',
            'description' => 'Rencana akhir tahun.',
            'target_amount' => 8000000,
            'start_date' => now()->subMonth()->toDateString(),
            'target_date' => now()->addYear()->toDateString(),
            'priority' => SavingsGoal::PRIORITY_LOW,
            'icon' => 'plane',
        ]);

        $response->assertRedirect(route('savings-goals.show', $goal));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('savings_goals', [
            'id' => $goal->id,
            'name' => 'Liburan Bali',
            'target_amount' => 8000000,
            'priority' => SavingsGoal::PRIORITY_LOW,
            'icon' => 'plane',
        ]);
    }

    public function test_user_can_remove_a_goal_photo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('target-images/old.jpg', 'image-bytes');

        $user = User::factory()->create();
        $goal = $this->goalFor($user, ['image_path' => 'target-images/old.jpg']);

        $this->actingAs($user)->patch(route('savings-goals.update', $goal), [
            'name' => $goal->name,
            'target_amount' => $goal->target_amount,
            'remove_image' => '1',
        ])->assertSessionHasNoErrors();

        $this->assertNull($goal->fresh()->image_path);
        Storage::disk('public')->assertMissing('target-images/old.jpg');
    }

    public function test_user_can_cancel_and_reactivate_a_goal(): void
    {
        $user = User::factory()->create();
        $goal = $this->goalFor($user);

        $this->actingAs($user)
            ->post(route('savings-goals.cancel', $goal))
            ->assertRedirect(route('savings-goals.show', $goal))
            ->assertSessionHas('success');

        $goal->refresh();

        $this->assertSame(SavingsGoal::STATUS_CANCELLED, $goal->status);
        $this->assertNotNull($goal->cancelled_at);
        $this->assertSame('Dibatalkan', $goal->display_status_label);

        $this->actingAs($user)
            ->post(route('savings-goals.reactivate', $goal))
            ->assertSessionHas('success');

        $goal->refresh();

        $this->assertSame(SavingsGoal::STATUS_ACTIVE, $goal->status);
        $this->assertNull($goal->cancelled_at);
    }

    public function test_goals_can_be_filtered_by_status(): void
    {
        $user = User::factory()->create();
        $this->goalFor($user, ['name' => 'Aktif']);
        $this->goalFor($user, ['name' => 'Selesai', 'status' => SavingsGoal::STATUS_COMPLETED]);
        $this->goalFor($user, ['name' => 'Batal', 'status' => SavingsGoal::STATUS_CANCELLED]);

        $this->actingAs($user)
            ->get(route('savings-goals.index', ['status' => 'cancelled']))
            ->assertOk()
            ->assertViewHas('goals', fn ($goals) => $goals->count() === 1 && $goals->first()->name === 'Batal')
            ->assertSee('Batal')
            ->assertDontSee('Selesai');

        $this->actingAs($user)
            ->get(route('savings-goals.index', ['status' => 'completed']))
            ->assertOk()
            ->assertViewHas('goals', fn ($goals) => $goals->count() === 1 && $goals->first()->name === 'Selesai');
    }

    public function test_goal_without_transactions_can_be_deleted(): void
    {
        $user = User::factory()->create();
        $goal = $this->goalFor($user);

        $this->actingAs($user)
            ->delete(route('savings-goals.destroy', $goal))
            ->assertRedirect(route('savings-goals.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('savings_goals', ['id' => $goal->id]);
    }

    public function test_goal_with_transaction_history_cannot_be_deleted(): void
    {
        $user = User::factory()->create();
        $goal = $this->goalFor($user);

        $this->transaction($user, $goal, SavingsTransaction::TYPE_DEPOSIT, 500000);

        $this->actingAs($user)
            ->delete(route('savings-goals.destroy', $goal))
            ->assertRedirect(route('savings-goals.show', $goal))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('savings_goals', ['id' => $goal->id]);
        $this->assertDatabaseHas('savings_transactions', ['savings_goal_id' => $goal->id]);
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
        ?\DateTimeInterface $date = null,
    ): SavingsTransaction {
        return SavingsTransaction::create([
            'user_id' => $user->id,
            'savings_goal_id' => $goal->id,
            'type' => $type,
            'amount' => $amount,
            'transaction_date' => ($date ?? now())->format('Y-m-d'),
        ]);
    }
}
