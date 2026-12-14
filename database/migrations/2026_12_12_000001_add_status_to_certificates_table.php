<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// PBI 14 - Status sertifikat (aktif / dicabut). Kolom revoked_at dan
// revocation_reason sudah ada sejak migration awal, jadi hanya ditambah bila belum ada.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            if (! Schema::hasColumn('certificates', 'status')) {
                // Default "aktif" agar seluruh data lama tetap dianggap sertifikat aktif.
                $table->string('status', 20)->default('aktif')->after('qr_path')->index();
            }
            if (! Schema::hasColumn('certificates', 'revoked_at')) {
                $table->timestamp('revoked_at')->nullable();
            }
            if (! Schema::hasColumn('certificates', 'revocation_reason')) {
                $table->text('revocation_reason')->nullable();
            }
        });

        // Sertifikat lama yang sudah pernah dicabut diselaraskan statusnya.
        DB::table('certificates')->whereNotNull('revoked_at')->update(['status' => 'dicabut']);
    }

    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            if (Schema::hasColumn('certificates', 'status')) {
                $table->dropIndex(['status']);
                $table->dropColumn('status');
            }
        });
    }
};
