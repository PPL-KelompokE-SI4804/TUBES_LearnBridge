<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookmark_folders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nama', 50);
            $table->timestamps();
            $table->unique(['user_id', 'nama']);
        });

        Schema::table('bookmarks', function (Blueprint $table) {
            $table->foreignId('folder_id')->nullable()->after('program_id')->constrained('bookmark_folders')->nullOnDelete();
            $table->text('catatan')->nullable()->after('folder_id');
        });
    }

    public function down(): void
    {
        Schema::table('bookmarks', function (Blueprint $table) {
            $table->dropForeign(['folder_id']);
            $table->dropColumn(['folder_id', 'catatan']);
        });
        Schema::dropIfExists('bookmark_folders');
    }
};
