<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_about_page_loads_with_doctor_content(): void
    {
        $this->seed();

        $response = $this->get('/about');

        $response->assertStatus(200);
        $response->assertSee('About Us');
        $response->assertSee('Dr. Arun Kumar A');
        $response->assertSee('Clinical Philosophy');
        $response->assertSee('Hospital Affiliations');
        $response->assertSee('Manipal Hospital, Electronics City');
    }
}
