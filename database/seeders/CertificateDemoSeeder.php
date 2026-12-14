<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\User;
use chillerlan\QRCode\Output\QROutputInterface;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

// PBI 14 - Data contoh satu sertifikat lengkap untuk dicoba di browser.
// Jalankan: php artisan db:seed --class=CertificateDemoSeeder (aman dijalankan berulang).
class CertificateDemoSeeder extends Seeder
{
    private const CODE = 'LB-2026-K7Q2M';

    public function run(): void
    {
        // Akun demo yang sama dengan DatabaseSeeder; dibuat bila belum ada.
        $admin = $this->user('admin@learnbridge.test', 'Admin LearnBridge', 'admin');
        $learner = $this->user('pelajar@learnbridge.test', 'Pelajar Demo', 'pelajar');
        $institutionUser = $this->user('desain@learnbridge.test', 'Akademi Desain Nusantara', 'institusi');

        DB::table('institutions')->updateOrInsert(
            ['user_id' => $institutionUser->id],
            [
                'name' => 'Akademi Desain Nusantara', 'type' => 'Lembaga pelatihan',
                'description' => 'Institusi contoh untuk mencoba penerbitan sertifikat LearnBridge.',
                'verification_status' => 'approved', 'is_active' => true,
                'created_at' => now(), 'updated_at' => now(),
            ]
        );
        $institutionId = DB::table('institutions')->where('user_id', $institutionUser->id)->value('id');

        DB::table('courses')->updateOrInsert(
            ['institution_id' => $institutionId, 'title' => 'Fundamental UI/UX Design untuk Pemula'],
            [
                'description' => 'Kursus contoh: prinsip dasar desain antarmuka, riset pengguna, dan prototipe.',
                'status' => 'published', 'passing_score' => 70,
                'created_at' => now(), 'updated_at' => now(),
            ]
        );
        $courseId = DB::table('courses')->where('institution_id', $institutionId)
            ->where('title', 'Fundamental UI/UX Design untuk Pemula')->value('id');

        DB::table('materials')->updateOrInsert(
            ['program_type' => 'course', 'program_id' => $courseId, 'title' => 'Pengenalan UI/UX'],
            ['body' => 'Perbedaan UI dan UX serta alur kerja desain produk digital.', 'position' => 1, 'created_at' => now(), 'updated_at' => now()]
        );
        $materialId = DB::table('materials')->where('program_type', 'course')->where('program_id', $courseId)
            ->where('title', 'Pengenalan UI/UX')->value('id');

        // Pelajar terdaftar dan sudah menyelesaikan seluruh materi (syarat kelulusan terpenuhi).
        DB::table('enrollments')->updateOrInsert(
            ['user_id' => $learner->id, 'program_type' => 'course', 'program_id' => $courseId],
            ['status' => 'active', 'enrolled_at' => now()->subWeeks(3), 'created_at' => now(), 'updated_at' => now()]
        );
        DB::table('material_progress')->updateOrInsert(
            ['user_id' => $learner->id, 'material_id' => $materialId],
            ['completed' => true, 'percent' => 100, 'created_at' => now(), 'updated_at' => now()]
        );

        // QR SVG disimpan di disk public, sama seperti penerbitan lewat CertificateController.
        $qrPath = 'certificates/'.self::CODE.'.svg';
        $svg = (new QRCode(new QROptions(['outputType' => QROutputInterface::MARKUP_SVG, 'outputBase64' => false, 'scale' => 6])))
            ->render(Certificate::verifyUrl(self::CODE));
        Storage::disk('public')->put($qrPath, $svg);

        Certificate::updateOrCreate(
            ['verification_code' => self::CODE],
            [
                'user_id' => $learner->id, 'program_type' => 'course', 'program_id' => $courseId,
                'qr_path' => $qrPath, 'status' => Certificate::STATUS_ACTIVE,
                'issued_by' => $admin->id, 'issued_at' => now(),
                'revoked_at' => null, 'revocation_reason' => null,
            ]
        );

        $this->command?->info('Sertifikat contoh '.self::CODE.' siap. Masuk sebagai pelajar@learnbridge.test (Belajar123!).');
    }

    private function user(string $email, string $name, string $role): User
    {
        return User::firstOrCreate(['email' => $email], ['name' => $name, 'role' => $role, 'password' => Hash::make('Belajar123!')]);
    }
}
