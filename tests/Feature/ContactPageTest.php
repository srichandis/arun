<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_contact_page_loads_with_locations_and_channels(): void
    {
        $this->seed();

        $response = $this->get('/contact');

        $response->assertStatus(200);
        $response->assertSee('Get in touch');
        $response->assertSee('Manipal Hospital, Electronics City');
        $response->assertSee('Aster RV Hospital, JP Nagar');
        $response->assertSee('urgent vascular concerns');
    }
}
