<?php

namespace Tests\Feature;

use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;
use Tests\Traits\SetupTestData;

class ReservationTest extends TestCase
{
    use RefreshDatabase, SetupTestData;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setupTestData();
    }

    public function test_owner_can_list_reservations(): void
    {
        $this->actingAs($this->owner)
            ->get(route('reservations.index'))
            ->assertOk();
    }

    public function test_owner_can_create_reservation(): void
    {
        $this->actingAs($this->owner)
            ->post(route('reservations.store'), [
                'date' => Carbon::tomorrow()->format('Y-m-d'),
                'time' => '18:00',
                'party_size' => 2,
                'guest_name' => 'Admin Rez',
                'guest_email' => 'admin-rez@test.pl',
                'guest_phone' => '+48 500 111 222',
                'source' => 'admin',
            ])
            ->assertRedirect(route('reservations.index'));

        $this->assertDatabaseHas('reservations', [
            'guest_email' => 'admin-rez@test.pl',
            'source' => 'admin',
        ]);
    }

    public function test_owner_can_update_status(): void
    {
        $reservation = Reservation::create([
            'restaurant_id' => $this->restaurant->id,
            'table_id' => $this->restaurant->tables->first()->id,
            'guest_name' => 'Status Test',
            'guest_email' => 'status@test.pl',
            'guest_phone' => '+48500000001',
            'party_size' => 2,
            'starts_at' => Carbon::tomorrow()->setTime(18, 0),
            'ends_at' => Carbon::tomorrow()->setTime(19, 30),
            'status' => 'pending',
            'cancellation_token' => Str::uuid(),
        ]);

        $this->actingAs($this->owner)
            ->patch(route('reservations.update-status', $reservation), ['status' => 'confirmed'])
            ->assertRedirect();

        $this->assertEquals('confirmed', $reservation->fresh()->status);
    }

    public function test_seated_and_completed_statuses(): void
    {
        $reservation = Reservation::create([
            'restaurant_id' => $this->restaurant->id,
            'table_id' => $this->restaurant->tables->first()->id,
            'guest_name' => 'Flow Test',
            'guest_email' => 'flow@test.pl',
            'guest_phone' => '+48500000002',
            'party_size' => 2,
            'starts_at' => Carbon::tomorrow()->setTime(18, 0),
            'ends_at' => Carbon::tomorrow()->setTime(19, 30),
            'status' => 'confirmed',
            'cancellation_token' => Str::uuid(),
        ]);

        $this->actingAs($this->owner)
            ->patch(route('reservations.update-status', $reservation), ['status' => 'seated']);
        $this->assertEquals('seated', $reservation->fresh()->status);

        $this->actingAs($this->owner)
            ->patch(route('reservations.update-status', $reservation), ['status' => 'completed']);
        $this->assertEquals('completed', $reservation->fresh()->status);
    }

    public function test_owner_can_delete_reservation(): void
    {
        $reservation = Reservation::create([
            'restaurant_id' => $this->restaurant->id,
            'guest_name' => 'Delete Test',
            'guest_email' => 'delete@test.pl',
            'guest_phone' => '+48500000003',
            'party_size' => 2,
            'starts_at' => Carbon::tomorrow()->setTime(18, 0),
            'ends_at' => Carbon::tomorrow()->setTime(19, 30),
            'status' => 'pending',
            'cancellation_token' => Str::uuid(),
        ]);

        $this->actingAs($this->owner)
            ->delete(route('reservations.destroy', $reservation))
            ->assertRedirect();

        $this->assertDatabaseMissing('reservations', ['id' => $reservation->id]);
    }
}
