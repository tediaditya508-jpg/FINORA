<?php

namespace Tests\Feature;

use App\Models\SavingsGoal;
use App\Models\SavingsTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render(): void
    {
        $this->get('/')->assertOk()->assertSee('FINORA');
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }

    public function test_readiness_endpoint_reports_healthy_application(): void
    {
        $this->get('/health/ready')
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('checks.app_key', true)
            ->assertJsonPath('checks.database', true);
    }

    public function test_vite_assets_use_https_behind_railway_proxy(): void
    {
        $response = $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'finora-production-7c521994.up.railway.app',
        ])->get('/');

        $response->assertOk();

        $html = $response->getContent();

        $this->assertStringNotContainsString(
            'http://finora-production-7c521994.up.railway.app/build/assets/',
            $html
        );
        $this->assertMatchesRegularExpression(
            '#https://finora-production-7c521994\.up\.railway\.app/build/assets/#',
            $html
        );
    }

    public function test_legacy_urls_redirect_to_savings_pages(): void
    {
        $this->get('/target-tabungan')->assertRedirect('/tabungan');
        $this->get('/target-tabungan/tambah')->assertRedirect('/tabungan/tambah');
    }

    public function test_all_authenticated_pages_render_successfully(): void
    {
        $user = User::factory()->create();
        $goal = $user->savingsGoals()->create([
            'name' => 'Dana Darurat',
            'description' => 'Cadangan enam bulan.',
            'target_amount' => 5000000,
            'target_date' => now()->addMonths(6)->toDateString(),
            'status' => SavingsGoal::STATUS_ACTIVE,
        ]);

        $transaction = SavingsTransaction::create([
            'user_id' => $user->id,
            'savings_goal_id' => $goal->id,
            'type' => SavingsTransaction::TYPE_DEPOSIT,
            'amount' => 500000,
            'transaction_date' => now()->toDateString(),
        ]);

        $pages = [
            route('dashboard'),
            route('savings-goals.index'),
            route('savings-goals.create'),
            route('savings-goals.show', $goal),
            route('savings-goals.edit', $goal),
            route('transactions.index'),
            route('transactions.create'),
            route('transactions.show', $transaction),
            route('reports.index'),
            route('reports.print'),
            route('profile.edit'),
            route('settings.edit'),
            route('notifications.index'),
        ];

        foreach ($pages as $url) {
            $this->actingAs($user)->get($url)->assertOk();
        }
    }

    public function test_sidebar_contains_required_navigation(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertSee('Dashboard')
            ->assertSee('Target Tabungan')
            ->assertSee('Transaksi')
            ->assertSee('Riwayat Transaksi')
            ->assertSee('Laporan')
            ->assertSee('Profil')
            ->assertSee('Pengaturan')
            ->assertSee('Notifikasi')
            ->assertSee(route('savings-goals.index'))
            ->assertSee(route('transactions.index'))
            ->assertSee(route('reports.index'))
            ->assertSee(route('profile.edit'))
            ->assertSee(route('settings.edit'))
            ->assertSee(route('notifications.index'));
    }
}
