<?php

namespace Tests\Feature;

use App\Models\AppointmentBooking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_admin_to_login(): void
    {
        $this->get('/admin/appointments')
            ->assertStatus(302)
            ->assertRedirect(route('admin.login'));
    }

    public function test_login_page_loads_for_guests(): void
    {
        $this->get(route('admin.login'))
            ->assertStatus(200)
            ->assertSee('Admin Login')
            ->assertSee('Sign In');
    }

    public function test_users_can_authenticate_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        Volt::test('admin.login')
            ->set('email', 'admin@example.com')
            ->set('password', 'password')
            ->call('authenticate');

        $this->assertAuthenticatedAs($user);
    }

    public function test_authenticated_users_can_view_bookings(): void
    {
        $user = User::factory()->create();

        $booking = AppointmentBooking::create([
            'patient_name' => 'Ramesh Chandra',
            'phone' => '+91 98765 43210',
            'email' => 'ramesh@example.com',
            'hospital' => 'Manipal Hospital, Electronics City',
            'preferred_date' => '2026-09-25',
            'preferred_time' => '09:30 AM - Morning Slot',
            'condition' => 'Varicose Veins',
            'notes' => null,
        ]);

        $this->actingAs($user)
            ->get(route('admin.appointments.index'))
            ->assertStatus(200)
            ->assertSee('Ramesh Chandra')
            ->assertSee('Varicose Veins')
            ->assertSee('Manipal Hospital, Electronics City');
    }

    public function test_users_can_delete_bookings(): void
    {
        $user = User::factory()->create();

        $booking = AppointmentBooking::create([
            'patient_name' => 'Delete Me',
            'phone' => '+91 90000 00000',
            'email' => '',
            'hospital' => 'Aster RV Hospital, JP Nagar',
            'preferred_date' => '',
            'preferred_time' => '11:30 AM - Midday Slot',
            'condition' => 'Aneurysms',
            'notes' => null,
        ]);

        Volt::test('admin.appointments')
            ->call('delete', $booking->id);

        $this->assertDatabaseMissing('appointment_bookings', ['id' => $booking->id]);
    }

    public function test_search_filters_bookings(): void
    {
        $user = User::factory()->create();

        AppointmentBooking::create([
            'patient_name' => 'Alpha Patient',
            'phone' => '+91 90000 00001',
            'email' => '',
            'hospital' => 'Manipal Hospital, Electronics City',
            'preferred_date' => '',
            'preferred_time' => '09:30 AM - Morning Slot',
            'condition' => 'Varicose Veins',
            'notes' => null,
        ]);

        AppointmentBooking::create([
            'patient_name' => 'Beta Patient',
            'phone' => '+91 90000 00002',
            'email' => '',
            'hospital' => 'Aster RV Hospital, JP Nagar',
            'preferred_date' => '',
            'preferred_time' => '11:30 AM - Midday Slot',
            'condition' => 'Aneurysms',
            'notes' => null,
        ]);

        $component = Volt::test('admin.appointments')
            ->set('search', 'Beta');

        $html = $component->html();
        $this->assertStringContainsString('Beta Patient', $html);
        $this->assertStringNotContainsString('Alpha Patient', $html);
    }
}
