<?php

namespace Tests\Browser\Admin;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Laravel\Dusk\Browser;
use Tests\Browser\Support\LmsDuskTestCase;

class BootcampManagementTest extends LmsDuskTestCase
{
    public function test_admin_can_create_edit_bootcamp_and_add_pdf_and_link_material(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $institutionUser = User::factory()->create(['role' => 'institusi']);
        $institutionId = $this->createInstitution($institutionUser, 'approved', 'Institusi Bootcamp Test');
        $title = 'Bootcamp Test ' . uniqid();
        $editedTitle = $title . ' Diedit';

        $this->browse(function (Browser $browser) use ($admin, $institutionId, $title, $editedTitle) {
            $this->loginAndOpenDashboard($browser, $admin);
            $this->createProgramFromDashboard($browser, 'bootcamp', $institutionId, $title);
            $this->editProgramFromModule($browser, 'bootcamp', $editedTitle);

            $bootcamp = DB::table('bootcamps')->where('title', $editedTitle)->first();
            $this->assertNotNull($bootcamp);

            $this->addPdfMaterial(
                $browser,
                '/bootcamp/' . $bootcamp->id,
                'Materi Bootcamp PDF',
                'https://example.com/video-bootcamp'
            );
        });

        $material = DB::table('materials')
            ->where('program_type', 'bootcamp')
            ->where('title', 'Materi Bootcamp PDF')
            ->first();

        $this->assertNotNull($material);
        $this->assertSame('https://example.com/video-bootcamp', $material->source_url);
        Storage::disk('local')->assertExists($material->file_path);
    }
}
