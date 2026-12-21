<?php

namespace Tests\Browser\Concerns;

use App\Models\Certificate;
use App\Models\User;
use App\Services\CertificateService;
use Illuminate\Support\Facades\DB;
use Laravel\Dusk\Browser;

/**
 * Pembuat data uji untuk test Dusk PBI 14, 15, 16.
 * Pola sama dengan test Feature (UserFactory + DB::table), sehingga setiap test
 * membuat datanya sendiri dan tidak bergantung pada isi database development.
 */
trait LearnBridgeData
{
    protected function admin(array $attributes = []): User
    {
        return User::factory()->create($attributes + ['role' => 'admin', 'name' => 'Admin Uji']);
    }

    protected function learner(string $name = 'Pelajar Uji', array $attributes = []): User
    {
        return User::factory()->create($attributes + ['role' => 'pelajar', 'name' => $name]);
    }

    // Kursus tayang dari institusi aktif yang sudah disetujui. Mengembalikan id kursus.
    protected function publishedCourse(string $title = 'Kursus Uji', string $institution = 'Institusi Uji', string $category = 'Kategori Uji'): int
    {
        $owner = User::factory()->create(['role' => 'institusi', 'name' => 'Pengelola '.$institution]);
        $institutionId = DB::table('institutions')->insertGetId([
            'user_id' => $owner->id, 'name' => $institution, 'verification_status' => 'approved',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('categories')->insertOrIgnore(['name' => $category, 'created_at' => now(), 'updated_at' => now()]);
        $categoryId = DB::table('categories')->where('name', $category)->value('id');

        return DB::table('courses')->insertGetId([
            'institution_id' => $institutionId, 'category_id' => $categoryId, 'title' => $title,
            'description' => 'Deskripsi '.$title.'.', 'status' => 'published', 'passing_score' => 70,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    protected function material(int $courseId, string $title = 'Materi Uji', int $position = 1): int
    {
        return DB::table('materials')->insertGetId([
            'program_type' => 'course', 'program_id' => $courseId, 'title' => $title,
            'body' => 'Isi '.$title.'.', 'position' => $position, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    protected function enroll(User $user, int $courseId): int
    {
        return DB::table('enrollments')->insertGetId([
            'user_id' => $user->id, 'program_type' => 'course', 'program_id' => $courseId,
            'status' => 'active', 'enrolled_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    protected function completeMaterials(User $user, int $courseId): void
    {
        $materialIds = DB::table('materials')->where('program_type', 'course')->where('program_id', $courseId)->pluck('id');
        foreach ($materialIds as $materialId) {
            DB::table('material_progress')->insert([
                'user_id' => $user->id, 'material_id' => $materialId, 'completed' => true, 'percent' => 100,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    // Pendaftaran yang memenuhi syarat sertifikat: kursus tayang, satu materi, seluruh materi selesai (tanpa kuis).
    protected function qualifiedEnrollment(User $learner, string $courseTitle = 'Kursus Uji'): int
    {
        $courseId = $this->publishedCourse($courseTitle, 'Institusi '.$courseTitle);
        $this->material($courseId, 'Materi '.$courseTitle);
        $enrollmentId = $this->enroll($learner, $courseId);
        $this->completeMaterials($learner, $courseId);

        return $enrollmentId;
    }

    // Menerbitkan sertifikat lewat service yang sama dengan halaman admin (kode unik + QR).
    protected function issueCertificate(int $enrollmentId, User $admin): Certificate
    {
        return app(CertificateService::class)->issue($enrollmentId, $admin->id);
    }

    protected function note(User $user, int $materialId, string $body, array $attributes = []): int
    {
        return DB::table('material_notes')->insertGetId($attributes + [
            'user_id' => $user->id, 'material_id' => $materialId, 'body' => $body,
            'is_pinned' => false, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    protected function bookmark(User $user, int $courseId, array $attributes = []): int
    {
        return DB::table('bookmarks')->insertGetId($attributes + [
            'user_id' => $user->id, 'program_type' => 'course', 'program_id' => $courseId,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    /**
     * Meniru pengguna yang memanipulasi halaman (misalnya lewat DevTools): membuat form
     * dengan method & token CSRF sesi aktif, lalu mengirimkannya dari browser.
     * Dipakai untuk menguji bahwa server tetap menolak aksi yang tidak disediakan di tampilan.
     */
    protected function submitForgedForm(Browser $browser, string $method, string $action, array $fields = []): void
    {
        $browser->script(sprintf(<<<'JS'
            (() => {
                const token = document.querySelector('input[name="_token"]')?.value
                    || document.querySelector('meta[name="csrf-token"]')?.content || '';
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = %s;
                const fields = Object.assign({ _token: token, _method: %s }, %s);
                Object.entries(fields).forEach(([name, value]) => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = name;
                    input.value = value;
                    form.appendChild(input);
                });
                document.body.appendChild(form);
                form.submit();
            })();
        JS, json_encode($action), json_encode(strtoupper($method)), json_encode((object) $fields)));
    }

    // Menghapus atribut validasi HTML (required/maxlength) agar validasi server ikut teruji.
    protected function removeHtmlValidation(Browser $browser, string $selector): void
    {
        $browser->script(sprintf(
            "document.querySelectorAll(%s).forEach(el => { el.removeAttribute('required'); el.removeAttribute('maxlength'); el.removeAttribute('pattern'); });",
            json_encode($selector)
        ));
    }

    // Teks terlihat dari elemen-elemen yang cocok, berurutan sesuai tampilan.
    protected function textsOf(Browser $browser, string $selector): array
    {
        return $browser->script(sprintf(
            'return Array.from(document.querySelectorAll(%s)).map(el => el.textContent.trim());',
            json_encode($selector)
        ))[0];
    }
}
