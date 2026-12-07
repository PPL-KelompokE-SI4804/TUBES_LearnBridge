<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->text('instructions')->nullable()->after('title');
            $table->unsignedInteger('duration_minutes')->nullable()->after('passing_score');
            $table->unsignedTinyInteger('attempt_limit')->nullable()->after('duration_minutes');
            // active dapat dikerjakan pelajar, restricted dibatasi admin, flagged ditandai bermasalah.
            $table->string('status', 20)->default('active')->index()->after('attempt_limit');
        });
    }

    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn(['instructions', 'duration_minutes', 'attempt_limit', 'status']);
        });
    }
};
