<?php

namespace Tests\Browser\Admin;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Laravel\Dusk\Browser;
use Tests\Browser\Support\LmsDuskTestCase;

class CourseManagementTest extends LmsDuskTestCase
{
    public function test_admin_can_create_edit_course_and_add_pdf_and_link_material(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $institutionUser = User::factory()->create(['role' => 'institusi']);
        $institutionId = $this->createInstitution($institutionUser, 'approved', 'Institusi Kursus Test');
        $title = 'Kursus Test ' . uniqid();
        $editedTitle = $title . ' Diedit';

        $this->browse(function (Browser $browser) use ($admin, $institutionId, $title, $editedTitle) {
            $this->loginAndOpenDashboard($browser, $admin);
            $this->createProgramFromDashboard($browser, 'course', $institutionId, $title);
            $this->editProgramFromModule($browser, 'kursus', $editedTitle);

            $course = DB::table('courses')->where('title', $editedTitle)->first();
            $this->assertNotNull($course);

            $this->addPdfMaterial(
                $browser,
                '/course/' . $course->id,
                'Materi Kursus PDF',
                'https://example.com/video-kursus'
            );
        });

        $material = DB::table('materials')
            ->where('program_type', 'course')
            ->where('title', 'Materi Kursus PDF')
            ->first();

        $this->assertNotNull($material);
        $this->assertSame('https://example.com/video-kursus', $material->source_url);
        Storage::disk('local')->assertExists($material->file_path);
    }
}
