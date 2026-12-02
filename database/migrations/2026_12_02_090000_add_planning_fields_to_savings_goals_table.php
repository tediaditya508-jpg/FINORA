<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('savings_goals', function (Blueprint $table) {
            $table->string('icon')->default('target');
            $table->string('image_path')->nullable();
            $table->date('start_date')->nullable();
            $table->string('priority')->default('medium');
            $table->timestamp('cancelled_at')->nullable();
        });

        // Backfill planning fields for goals created before this migration.
        DB::table('savings_goals')
            ->whereNull('start_date')
            ->update(['start_date' => DB::raw('DATE(created_at)')]);

        DB::table('savings_goals')
            ->whereNull('icon')
            ->orWhere('icon', '')
            ->update(['icon' => 'target']);

        DB::table('savings_goals')
            ->whereNull('priority')
            ->orWhere('priority', '')
            ->update(['priority' => 'medium']);
    }

    public function down(): void
    {
        Schema::table('savings_goals', function (Blueprint $table) {
            $table->dropColumn(['icon', 'image_path', 'start_date', 'priority', 'cancelled_at']);
        });
    }
};
