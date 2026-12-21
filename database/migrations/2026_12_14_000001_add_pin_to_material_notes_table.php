<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// PBI 15 - Pin catatan penting. Default false agar seluruh catatan lama tetap tidak di-pin.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('material_notes', function (Blueprint $table) {
            if (! Schema::hasColumn('material_notes', 'is_pinned')) {
                $table->boolean('is_pinned')->default(false)->after('body');
            }
            if (! Schema::hasColumn('material_notes', 'pinned_at')) {
                $table->timestamp('pinned_at')->nullable()->after('is_pinned');
            }
            $table->index(['user_id', 'is_pinned'], 'material_notes_user_pinned_index');
        });
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() === 'mysql' && ! Schema::hasIndex('material_notes', ['user_id'])) {
            Schema::table('material_notes', function (Blueprint $table) {
                $table->index('user_id');
            });
        }

        Schema::table('material_notes', function (Blueprint $table) {
            if (Schema::hasIndex('material_notes', 'material_notes_user_pinned_index')) {
                $table->dropIndex('material_notes_user_pinned_index');
            }
            $drop = array_values(array_filter(['is_pinned', 'pinned_at'], fn (string $col) => Schema::hasColumn('material_notes', $col)));
            if ($drop !== []) {
                $table->dropColumn($drop);
            }
        });
    }
};
