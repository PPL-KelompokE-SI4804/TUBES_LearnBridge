<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->string('program_type')->nullable()->after('institution_id');
            $table->unsignedBigInteger('program_id')->nullable()->after('program_type');
            $table->index(['program_type', 'program_id'], 'announcements_program_target_index');
        });
    }

    public function down(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->dropIndex('announcements_program_target_index');
            $table->dropColumn(['program_type', 'program_id']);
        });
    }
};
