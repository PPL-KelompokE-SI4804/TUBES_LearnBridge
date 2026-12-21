<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->string('priority')->default('medium')->index();
            $table->text('admin_notes')->nullable();
            $table->text('resolution_action')->nullable();
            $table->text('dismissal_reason')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->json('handling_history')->nullable();
            $table->index(['user_id', 'content_type', 'content_id', 'status'], 'reports_active_duplicate_lookup_index');
        });

        DB::table('reports')->where('status', 'open')->update(['status' => 'pending']);
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() === 'mysql' && ! Schema::hasIndex('reports', ['user_id'])) {
            Schema::table('reports', function (Blueprint $table) {
                $table->index('user_id');
            });
        }

        Schema::table('reports', function (Blueprint $table) {
            if (Schema::hasIndex('reports', 'reports_active_duplicate_lookup_index')) {
                $table->dropIndex('reports_active_duplicate_lookup_index');
            }
            if (Schema::hasIndex('reports', ['priority'])) {
                $table->dropIndex(['priority']);
            }
            $table->dropColumn([
                'priority',
                'admin_notes',
                'resolution_action',
                'dismissal_reason',
                'resolved_at',
                'handling_history',
            ]);
        });
    }
};
