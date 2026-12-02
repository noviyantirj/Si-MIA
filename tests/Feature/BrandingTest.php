<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_uses_si_mia_branding(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Si MIA')
            ->assertDontSee('NeoBolt');
    }
}
