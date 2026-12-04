<?php

namespace Tests\Feature;

use App\Models\SavingsGoal;
use App\Models\SavingsTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SettingsNotificationReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_settings_page_loads_and_preferences_are_saved(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('settings.edit'))
            ->assertOk()
            ->assertSee('Periode dashboard')
            ->assertSee('Notifikasi');

        $this->actingAs($user)
            ->patch(route('settings.update'), [
                'dashboard_period' => '7d',
                'notify_transactions' => '1',
            ])
            ->assertRedirect(route('settings.edit'))
            ->assertSessionHasNoErrors();

        $user->refresh();

        $this->assertSame('7d', $user->dashboard_period);
        $this->assertTrue($user->notify_transactions);
        $this->assertFalse($user->notify_goal_completed);
    }

    public function test_dashboard_accepts_supported_period_filters(): void
    {
        $user = User::factory()->create();

        foreach (['7d', '30d', '3m', '1y'] as $period) {
            $this->actingAs($user)
                ->get(route('dashboard', ['period' => $period]))
                ->assertOk()
                ->assertViewHas('period', $period);
        }

        $this->actingAs($user)
            ->from(route('dashboard'))
            ->get(route('dashboard', ['period' => 'invalid']))
            ->assertSessionHasErrors('period');
    }

    public function test_transaction_creates_a_real_database_notification_that_can_be_read(): void
    {
        $user = User::factory()->create();
        $goal = $this->goalFor($user, ['target_amount' => 10000000]);

        $this->actingAs($user)
            ->post(route('transactions.store'), [
                'savings_goal_id' => $goal->id,
                'type' => SavingsTransaction::TYPE_DEPOSIT,
                'amount' => 125000,
                'transaction_date' => now()->toDateString(),
                'method' => SavingsTransaction::METHOD_CASH,
            ])
            ->assertSessionHasNoErrors();

        $notification = $user->notifications()->first();

        $this->assertNotNull($notification);
        $this->assertSame('Setoran berhasil dicatat', $notification->data['title']);
        $this->assertNull($notification->read_at);

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Setoran berhasil dicatat')
            ->assertSee('125.000');

        $this->actingAs($user)
            ->post(route('notifications.read', $notification->id))
            ->assertRedirect();

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_user_cannot_mark_another_users_notification_as_read(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $goal = $this->goalFor($owner);

        $this->actingAs($owner)->post(route('transactions.store'), [
            'savings_goal_id' => $goal->id,
            'type' => SavingsTransaction::TYPE_DEPOSIT,
            'amount' => 50000,
            'transaction_date' => now()->toDateString(),
            'method' => SavingsTransaction::METHOD_CASH,
        ])->assertSessionHasNoErrors();

        $notification = $owner->notifications()->firstOrFail();

        $this->actingAs($intruder)
            ->post(route('notifications.read', $notification->id))
            ->assertNotFound();

        $this->assertNull($notification->fresh()->read_at);
    }

    public function test_mark_all_notifications_as_read_only_affects_current_user(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $goal = $this->goalFor($user);
        $otherGoal = $this->goalFor($other);

        foreach ([[$user, $goal], [$other, $otherGoal]] as [$owner, $ownerGoal]) {
            $this->actingAs($owner)->post(route('transactions.store'), [
                'savings_goal_id' => $ownerGoal->id,
                'type' => SavingsTransaction::TYPE_DEPOSIT,
                'amount' => 75000,
                'transaction_date' => now()->toDateString(),
                'method' => SavingsTransaction::METHOD_CASH,
            ])->assertSessionHasNoErrors();
        }

        $this->assertSame(1, $user->unreadNotifications()->count());
        $this->assertSame(1, $other->unreadNotifications()->count());

        $this->actingAs($user)->post(route('notifications.read-all'))->assertRedirect();

        $this->assertSame(0, $user->unreadNotifications()->count());
        $this->assertSame(1, $other->unreadNotifications()->count());
    }

    public function test_report_can_be_exported_as_csv_and_printed(): void
    {
        $user = User::factory()->create(['name' => 'Pengguna Laporan']);
        $goal = $this->goalFor($user);

        $this->actingAs($user)->post(route('transactions.store'), [
            'savings_goal_id' => $goal->id,
            'type' => SavingsTransaction::TYPE_DEPOSIT,
            'amount' => 250000,
            'transaction_date' => now()->toDateString(),
            'method' => SavingsTransaction::METHOD_TRANSFER,
            'description' => 'Setoran laporan',
        ])->assertSessionHasNoErrors();

        $csv = $this->actingAs($user)->get(route('reports.export', ['period' => '1m']));
        $csv->assertOk();
        $csv->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $csv->assertDownload();

        $content = $csv->streamedContent();
        $this->assertStringContainsString('Tanggal,Waktu,Jenis', $content);
        $this->assertStringContainsString('Setoran laporan', $content);
        $this->assertStringContainsString('250000', $content);

        $this->actingAs($user)
            ->get(route('reports.print', ['period' => '1m']))
            ->assertOk()
            ->assertSee('Laporan Keuangan')
            ->assertSee('Pengguna Laporan')
            ->assertSee('Setoran laporan');
    }

    public function test_avatar_can_be_uploaded_and_removed(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => UploadedFile::fake()->image('avatar.jpg', 320, 320),
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('profile.edit'));

        $user->refresh();

        $this->assertNotNull($user->avatar_path);
        Storage::disk('public')->assertExists($user->avatar_path);

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'remove_avatar' => '1',
            ])
            ->assertSessionHasNoErrors();

        $this->assertNull($user->fresh()->avatar_path);
        Storage::disk('public')->assertMissing($user->avatar_path);
    }

    public function test_unknown_pages_use_the_custom_error_view(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan');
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
}
