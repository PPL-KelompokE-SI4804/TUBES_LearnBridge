<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->string('type')->default('platform')->index();
            $table->foreignId('institution_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            $table->string('status')->default('draft')->index();
        });

        DB::table('announcements')
            ->whereNotNull('published_at')
            ->update(['status' => 'published']);

        $institutions = DB::table('institutions')->get(['id', 'user_id']);
        foreach ($institutions as $institution) {
            DB::table('announcements')
                ->where('user_id', $institution->user_id)
                ->update([
                    'type' => 'institution',
                    'institution_id' => $institution->id,
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->dropConstrainedForeignId('institution_id');
            $table->dropColumn(['type', 'status']);
        });
    }
};
