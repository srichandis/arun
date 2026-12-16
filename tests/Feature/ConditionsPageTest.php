<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConditionsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_conditions_page_loads_with_all_conditions(): void
    {
        $this->seed();

        $response = $this->get('/conditions');

        $response->assertStatus(200);
        $response->assertSee('Conditions We Treat');
        $response->assertSee('Varicose Veins');
        $response->assertSee('Warning Signs');
        $response->assertSee('Accurate diagnosis before any treatment');
    }
}
