<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // PBI 14: menyimpan path berkas QR Code verifikasi publik per sertifikat.
        // Kolom baru nullable sehingga tidak mengubah atau menghapus data lama.
        Schema::table('certificates', function (Blueprint $table) {
            $table->string('qr_path')->nullable()->after('verification_code');
        });
    }

    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->dropColumn('qr_path');
        });
    }
};
