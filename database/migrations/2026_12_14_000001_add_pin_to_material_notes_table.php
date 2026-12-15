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
        Schema::table('material_notes', function (Blueprint $table) {
            $table->dropIndex('material_notes_user_pinned_index');
            $table->dropColumn(['is_pinned', 'pinned_at']);
        });
    }
};
