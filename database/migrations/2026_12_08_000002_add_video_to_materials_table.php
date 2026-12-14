<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('materials', function (Blueprint $table) {
            if (! Schema::hasColumn('materials', 'video_path')) {
                $table->string('video_path')->nullable()->after('file_name');
            }
            if (! Schema::hasColumn('materials', 'video_name')) {
                $table->string('video_name')->nullable()->after('video_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('materials', function (Blueprint $table) {
            $drop = array_values(array_filter(['video_path', 'video_name'], fn (string $col) => Schema::hasColumn('materials', $col)));
            if ($drop !== []) {
                $table->dropColumn($drop);
            }
        });
    }
};
