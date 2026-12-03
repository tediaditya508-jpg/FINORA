<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar_path')->nullable();
            $table->string('dashboard_period', 20)->default('30d');
            $table->boolean('notify_transactions')->default(true);
            $table->boolean('notify_goal_completed')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'avatar_path',
                'dashboard_period',
                'notify_transactions',
                'notify_goal_completed',
            ]);
        });
    }
};
