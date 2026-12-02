<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('savings_transactions', function (Blueprint $table) {
            $table->string('category')->nullable();
            $table->string('reason')->nullable();
            $table->string('method')->nullable();
            $table->time('transaction_time')->nullable();
            $table->decimal('balance_before', 15, 2)->default(0);
            $table->decimal('balance_after', 15, 2)->default(0);
            $table->string('idempotency_key', 64)->nullable()->unique();
        });

        // Backfill the new audit fields for any transaction created before this migration.
        DB::table('savings_transactions')
            ->whereNull('transaction_time')
            ->update(['transaction_time' => '00:00:00']);

        DB::table('savings_transactions')
            ->whereNull('method')
            ->update(['method' => 'other']);

        DB::table('savings_transactions')
            ->where('type', 'deposit')
            ->whereNull('category')
            ->update(['category' => 'setoran']);

        DB::table('savings_transactions')
            ->where('type', 'withdrawal')
            ->whereNull('category')
            ->update(['category' => 'lainnya']);

        // Rebuild balance snapshots per goal in chronological order.
        $goalIds = DB::table('savings_transactions')->distinct()->pluck('savings_goal_id');

        foreach ($goalIds as $goalId) {
            $balance = 0.0;

            $rows = DB::table('savings_transactions')
                ->where('savings_goal_id', $goalId)
                ->orderBy('transaction_date')
                ->orderBy('id')
                ->get(['id', 'type', 'amount']);

            foreach ($rows as $row) {
                $amount = (float) $row->amount;
                $before = $balance;
                $balance = $row->type === 'deposit'
                    ? round($balance + $amount, 2)
                    : round($balance - $amount, 2);

                DB::table('savings_transactions')
                    ->where('id', $row->id)
                    ->update([
                        'balance_before' => $before,
                        'balance_after' => $balance,
                    ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('savings_transactions', function (Blueprint $table) {
            $table->dropUnique(['idempotency_key']);
            $table->dropColumn([
                'category',
                'reason',
                'method',
                'transaction_time',
                'balance_before',
                'balance_after',
                'idempotency_key',
            ]);
        });
    }
};
