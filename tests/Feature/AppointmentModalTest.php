<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
use Tests\TestCase;

class AppointmentModalTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_modal_offers_only_the_manipal_hospital_location(): void
    {
        Volt::test('site.appointment-modal')
            ->assertSee('Manipal Hospital, Electronics City')
            ->assertDontSee('Aster');
    }

    public function test_it_requires_a_patient_name_and_phone_number(): void
    {
        Volt::test('site.appointment-modal')
            ->call('save')
            ->assertHasErrors(['patientName', 'phone']);
    }

    public function test_a_submitted_request_is_stored_and_redirects_to_the_manipal_doctor_page(): void
    {
        Volt::test('site.appointment-modal')
            ->set('patientName', 'Ramesh Chandra')
            ->set('phone', '+91 98765 43210')
            ->call('save')
            ->assertRedirect('https://www.manipalhospitals.com/electronicscity/doctors/dr-a-arun-kumar-vascular-and-endovascular-surgeon/');

        $this->assertDatabaseHas('appointment_bookings', [
            'patient_name' => 'Ramesh Chandra',
            'phone' => '+91 98765 43210',
            'hospital' => 'Manipal Hospital, Electronics City',
        ]);
    }
}
