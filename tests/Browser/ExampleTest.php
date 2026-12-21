<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class ExampleTest extends DuskTestCase
{
    /**
     * A basic browser test example.
     */
    public function test_basic_example(): void
    {
        $this->browse(function (Browser $browser) {
            // Halaman awal LearnBridge mengarahkan tamu ke /login (bukan halaman welcome bawaan Laravel).
            $browser->visit('/')
                ->assertPathIs('/login')
                ->waitForText('Masuk ke akunmu');
        });
    }
}
