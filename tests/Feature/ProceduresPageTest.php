<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProceduresPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_procedures_page_loads_with_all_procedures(): void
    {
        $this->seed();

        $response = $this->get('/procedures');

        $response->assertStatus(200);
        $response->assertSee('Procedures &amp; Treatments', false);
        $response->assertSee('Endovenous Laser Treatment (EVLT)');
        $response->assertSee('Why minimally invasive first?');
        $response->assertSee('From first consult to full recovery');
    }
}
