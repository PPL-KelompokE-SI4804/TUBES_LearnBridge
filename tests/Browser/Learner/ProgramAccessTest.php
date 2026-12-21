<?php

namespace Tests\Browser\Learner;

use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\Browser\Support\LmsDuskTestCase;

class ProgramAccessTest extends LmsDuskTestCase
{
    public function test_enrolled_student_can_access_course_and_bootcamp_materials(): void
    {
        $institutionUser = User::factory()->create(['role' => 'institusi']);
        $institutionId = $this->createInstitution($institutionUser, 'approved', 'Institusi Pelajar Test');
        $student = User::factory()->create(['role' => 'pelajar']);

        $courseId = $this->createProgram('courses', $institutionId, 'Kursus untuk Pelajar');
        $bootcampId = $this->createProgram('bootcamps', $institutionId, 'Bootcamp untuk Pelajar');

        $courseMaterialId = $this->createMaterial('course', $courseId, 'Materi Kursus untuk Pelajar');
        $bootcampMaterialId = $this->createMaterial('bootcamp', $bootcampId, 'Materi Bootcamp untuk Pelajar');
        $this->enroll($student->id, 'course', $courseId);
        $this->enroll($student->id, 'bootcamp', $bootcampId);

        $this->browse(function (Browser $browser) use ($student, $courseId, $bootcampId) {
            $browser->loginAs($student)
                ->assertAuthenticated()
                ->visit('/course/' . $courseId)
                ->assertSee('Kursus untuk Pelajar')
                ->assertSee('Materi Kursus untuk Pelajar')
                ->assertDontSee('+ Tambah materi');

            $browser->visit('/bootcamp/' . $bootcampId)
                ->assertSee('Bootcamp untuk Pelajar')
                ->assertSee('Materi Bootcamp untuk Pelajar')
                ->assertDontSee('+ Tambah materi');
        });

        $this->assertDatabaseHas('materials', ['id' => $courseMaterialId]);
        $this->assertDatabaseHas('materials', ['id' => $bootcampMaterialId]);
    }
}
