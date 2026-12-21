<?php

namespace Tests\Browser\Institution;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Laravel\Dusk\Browser;
use Tests\Browser\Support\LmsDuskTestCase;

class ProgramManagementTest extends LmsDuskTestCase
{
    public function test_verified_institution_can_create_programs_and_manage_own_materials_only(): void
    {
        $institutionUser = User::factory()->create(['role' => 'institusi']);
        $institutionId = $this->createInstitution($institutionUser, 'approved', 'Institusi Pemilik');

        $otherInstitutionUser = User::factory()->create(['role' => 'institusi']);
        $otherInstitutionId = $this->createInstitution($otherInstitutionUser, 'approved', 'Institusi Lain');

        $foreignCourseId = $this->createProgram('courses', $otherInstitutionId, 'Kursus Institusi Lain');
        $foreignBootcampId = $this->createProgram('bootcamps', $otherInstitutionId, 'Bootcamp Institusi Lain');
        $courseTitle = 'Kursus Institusi ' . uniqid();
        $bootcampTitle = 'Bootcamp Institusi ' . uniqid();

        $this->browse(function (Browser $browser) use (
            $institutionUser,
            $courseTitle,
            $bootcampTitle,
            $foreignCourseId,
            $foreignBootcampId
        ) {
            $this->loginAndOpenDashboard($browser, $institutionUser);
            $this->createProgramFromDashboard($browser, 'course', null, $courseTitle);
            $this->createProgramFromDashboard($browser, 'bootcamp', null, $bootcampTitle);

            $course = DB::table('courses')->where('title', $courseTitle)->first();
            $bootcamp = DB::table('bootcamps')->where('title', $bootcampTitle)->first();
            $this->assertNotNull($course);
            $this->assertNotNull($bootcamp);

            $this->addPdfMaterial($browser, '/course/' . $course->id, 'Materi Milik Institusi');

            $browser->visit('/course/' . $foreignCourseId)->assertSee('403');
            $browser->visit('/bootcamp/' . $foreignBootcampId)->assertSee('403');
        });

        $this->assertDatabaseHas('courses', [
            'title' => $courseTitle,
            'institution_id' => $institutionId,
        ]);
        $this->assertDatabaseHas('bootcamps', [
            'title' => $bootcampTitle,
            'institution_id' => $institutionId,
        ]);
        $this->assertDatabaseHas('materials', [
            'program_type' => 'course',
            'title' => 'Materi Milik Institusi',
        ]);
    }
}
