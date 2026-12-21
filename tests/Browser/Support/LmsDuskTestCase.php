<?php

namespace Tests\Browser\Support;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Laravel\Dusk\Browser;

abstract class LmsDuskTestCase extends \Tests\DuskTestCase
{
    use DatabaseMigrations;

    protected string $pdfPath;
    protected array $uploadedPaths = [];

    protected function setUp(): void
    {
        parent::setUp();

        $basePath = tempnam(sys_get_temp_dir(), 'learnbridge-dusk-');
        $this->pdfPath = $basePath . '.pdf';
        rename($basePath, $this->pdfPath);

        file_put_contents(
            $this->pdfPath,
            "%PDF-1.4\n1 0 obj<</Type/Catalog>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF"
        );
    }

    protected function tearDown(): void
    {
        if ($this->uploadedPaths !== []) {
            Storage::disk('local')->delete($this->uploadedPaths);
        }

        if (isset($this->pdfPath) && file_exists($this->pdfPath)) {
            unlink($this->pdfPath);
        }

        parent::tearDown();
    }

    protected function createInstitution(User $user, string $status, string $name): int
    {
        return DB::table('institutions')->insertGetId([
            'user_id' => $user->id,
            'name' => $name,
            'verification_status' => $status,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    protected function createProgram(string $table, int $institutionId, string $title): int
    {
        return DB::table($table)->insertGetId([
            'institution_id' => $institutionId,
            'title' => $title,
            'description' => 'Program untuk test Dusk',
            'status' => 'published',
            'passing_score' => 70,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    protected function createMaterial(string $type, int $programId, string $title): int
    {
        return DB::table('materials')->insertGetId([
            'program_type' => $type,
            'program_id' => $programId,
            'title' => $title,
            'body' => 'Isi materi untuk test Dusk',
            'position' => 1,
            'section_number' => 1,
            'section_title' => 'Minggu 1',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    protected function enroll(int $userId, string $type, int $programId): void
    {
        DB::table('enrollments')->insert([
            'user_id' => $userId,
            'program_type' => $type,
            'program_id' => $programId,
            'status' => 'active',
            'enrolled_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    protected function loginAndOpenDashboard(Browser $browser, User $user): void
    {
        $browser->loginAs($user)
            ->assertAuthenticated()
            ->visit('/dashboard')
            ->assertPathIs('/dashboard');
    }

    protected function createProgramFromDashboard(
        Browser $browser,
        string $type,
        ?int $institutionId,
        string $title
    ): void {
        $panel = $type === 'course'
            ? 'dashboard-create-course'
            : 'dashboard-create-bootcamp';
        $toggleLabel = $type === 'course' ? '+ Tambah Kursus' : '+ Tambah Bootcamp';

        // Match the user-facing button label; this also works if the dashboard
        // markup changes its data attributes while retaining the same action.
        $browser->driver
            ->findElement(\Facebook\WebDriver\WebDriverBy::xpath(
                '//button[contains(normalize-space(.), ' . json_encode($toggleLabel) . ')]'
            ))
            ->click();
        $browser->assertVisible('#' . $panel);

        if ($institutionId !== null) {
            $browser->select(
                '#' . $panel . ' select[name="institution_id"]',
                (string) $institutionId
            );
        }

        $browser->type('#' . $panel . ' input[name="title"]', $title)
            ->select('#' . $panel . ' select[name="status"]', 'published')
            ->click('#' . $panel . ' form button.btn')
            ->waitForText($title);
    }

    protected function editProgramFromModule(
        Browser $browser,
        string $module,
        string $newTitle
    ): void {
        $browser->visit('/modul/' . $module)
            ->with('tbody tr', function (Browser $row) use ($newTitle) {
                $row->click('details summary')
                    ->clear('details form input[name="title"]')
                    ->type('details form input[name="title"]', $newTitle)
                    ->click('details form button.btn');
            })
            ->waitForText($newTitle)
            ->assertSee($newTitle);
    }

    protected function addPdfMaterial(
        Browser $browser,
        string $programUrl,
        string $title,
        ?string $sourceUrl = null
    ): void {
        $browser->visit($programUrl)
            ->click('#lms-add-material-toggle')
            ->assertVisible('#lms-add-material-panel')
            ->type('#lms-add-material-panel input[name="section_title"]', 'Minggu 1')
            ->type('#lms-add-material-panel input[name="title"]', $title)
            ->type('#lms-add-material-panel textarea[name="body"]', 'Isi materi test')
            ->attach('#lms-add-material-panel input[name="attachment"]', $this->pdfPath);

        if ($sourceUrl !== null) {
            $browser->type(
                '#lms-add-material-panel input[name="source_url"]',
                $sourceUrl
            );
        }

        $browser->click('#lms-add-material-panel form button.btn')
            ->waitForText($title);

        $material = DB::table('materials')->where('title', $title)->first();
        if ($material?->file_path) {
            $this->uploadedPaths[] = $material->file_path;
        }
    }
}
