<?php

namespace Tests\Browser\Institution;

use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\Browser\Support\LmsDuskTestCase;

class VerificationGateTest extends LmsDuskTestCase
{
    public function test_pending_institution_cannot_create_course_or_bootcamp(): void
    {
        $pendingInstitution = User::factory()->create(['role' => 'institusi']);
        $this->createInstitution($pendingInstitution, 'pending', 'Institusi Menunggu Verifikasi');

        $this->browse(function (Browser $browser) use ($pendingInstitution) {
            $browser->loginAs($pendingInstitution)
                ->assertAuthenticated()
                ->visit('/dashboard')
                ->assertDontSee('+ Tambah Kursus')
                ->assertDontSee('+ Tambah Bootcamp');

            $browser->visit('/modul/kursus')->assertDontSee('Simpan');
            $browser->visit('/modul/bootcamp')->assertDontSee('Simpan');
        });
    }
}
