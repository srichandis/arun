<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InsightsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_insights_page_loads_with_all_articles(): void
    {
        $this->seed();

        $response = $this->get('/insights');

        $response->assertStatus(200);
        $response->assertSee('Education. Awareness. Better Decisions.');
        $response->assertSee('Do all varicose veins need treatment?');
        $response->assertSee('For Medical Professionals');
        $response->assertSee('An informed patient makes better decisions');
    }
}
