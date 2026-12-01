<?php

namespace Tests\Feature;

use Tests\TestCase;

class BrandingTest extends TestCase
{
    public function test_landing_page_uses_si_mia_branding(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Si MIA')
            ->assertDontSee('NeoBolt');
    }
}
