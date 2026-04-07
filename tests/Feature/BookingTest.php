<?php

namespace Tests\Feature;

use App\Models\Guest;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;
use Tests\Traits\SetupTestData;

class BookingTest extends TestCase
{
    use RefreshDatabase, SetupTestData;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setupTestData();
    }

    private function tomorrow(string $time = '18:00'): array
    {
        $date = Carbon::tomorrow()->format('Y-m-d');
        return ['date' => $date, 'time' => $time];
    }

    public function test_can_create_reservation(): void
    {
        $response = $this->post('/book/test-restaurant', array_merge($this->tomorrow(), [
            'party_size' => 2,
            'guest_name' => 'Jan Test',
            'guest_email' => 'jan@test.pl',
            'guest_phone' => '+48 501 234 567',
        ]));

        $response->assertRedirect();
        $this->assertDatabaseHas('reservations', [
            'restaurant_id' => $this->restaurant->id,
            'guest_email' => 'jan@test.pl',
            'status' => 'pending',
        ]);
    }

    public function test_reservation_links_guest(): void
    {
        $this->post('/book/test-restaurant', array_merge($this->tomorrow(), [
            'party_size' => 2,
            'guest_name' => 'Jan Test',
            'guest_email' => 'jan@test.pl',
            'guest_phone' => '+48 501 234 567',
        ]));

        $this->assertDatabaseHas('guests', [
            'restaurant_id' => $this->restaurant->id,
            'email' => 'jan@test.pl',
        ]);

        $reservation = Reservation::where('guest_email', 'jan@test.pl')->first();
        $this->assertNotNull($reservation->guest_id);
    }

    public function test_duplicate_reservation_rejected(): void
    {
        $data = array_merge($this->tomorrow(), [
            'party_size' => 2,
            'guest_name' => 'Jan Test',
            'guest_email' => 'jan@test.pl',
            'guest_phone' => '+48 501 234 567',
        ]);

        $this->post('/book/test-restaurant', $data);
        $response = $this->post('/book/test-restaurant', $data);

        $response->assertSessionHasErrors('time');
    }

    public function test_blacklisted_guest_rejected(): void
    {
        Guest::factory()->create([
            'restaurant_id' => $this->restaurant->id,
            'email' => 'bad@test.pl',
            'tags' => ['blacklist'],
        ]);

        $response = $this->post('/book/test-restaurant', array_merge($this->tomorrow(), [
            'party_size' => 2,
            'guest_name' => 'Bad Guest',
            'guest_email' => 'bad@test.pl',
            'guest_phone' => '+48 500 000 000',
        ]));

        $response->assertSessionHasErrors('time');
        $this->assertDatabaseMissing('reservations', ['guest_email' => 'bad@test.pl']);
    }

    public function test_cancel_by_token(): void
    {
        $token = Str::uuid()->toString();
        $reservation = Reservation::create([
            'restaurant_id' => $this->restaurant->id,
            'table_id' => $this->restaurant->tables->first()->id,
            'guest_name' => 'Test',
            'guest_email' => 'test@cancel.pl',
            'guest_phone' => '+48500000001',
            'party_size' => 2,
            'starts_at' => Carbon::tomorrow()->setTime(18, 0),
            'ends_at' => Carbon::tomorrow()->setTime(19, 30),
            'status' => 'confirmed',
            'cancellation_token' => $token,
        ]);

        $response = $this->post("/book/test-restaurant/cancel/{$token}");

        $response->assertRedirect();
        $this->assertEquals('cancelled', $reservation->fresh()->status);
    }

    public function test_slots_returned(): void
    {
        $date = Carbon::tomorrow()->format('Y-m-d');

        $response = $this->get("/book/test-restaurant/slots?date={$date}&party_size=2");

        $response->assertOk();
        $response->assertJsonStructure(['slots']);
        $this->assertNotEmpty($response->json('slots'));
    }

    public function test_inactive_restaurant_shows_unavailable(): void
    {
        $this->restaurant->update(['is_active' => false]);

        $response = $this->get('/book/test-restaurant');

        $response->assertInertia(fn ($page) => $page->component('Booking/Unavailable'));
    }

    public function test_source_google_utm(): void
    {
        $response = $this->post('/book/test-restaurant?utm_source=google', array_merge($this->tomorrow(), [
            'party_size' => 2,
            'guest_name' => 'Google Guest',
            'guest_email' => 'google@test.pl',
            'guest_phone' => '+48 500 000 002',
            'source' => 'google',
        ]));

        $this->assertDatabaseHas('reservations', [
            'guest_email' => 'google@test.pl',
            'source' => 'google',
        ]);
    }

    public function test_source_facebook_utm(): void
    {
        $this->post('/book/test-restaurant', array_merge($this->tomorrow('19:00'), [
            'party_size' => 2,
            'guest_name' => 'FB Guest',
            'guest_email' => 'fb@test.pl',
            'guest_phone' => '+48 500 000 003',
            'source' => 'facebook',
        ]));

        $this->assertDatabaseHas('reservations', [
            'guest_email' => 'fb@test.pl',
            'source' => 'facebook',
        ]);
    }

    public function test_reconfirm_by_token(): void
    {
        $reconfToken = Str::uuid()->toString();
        $reservation = Reservation::create([
            'restaurant_id' => $this->restaurant->id,
            'table_id' => $this->restaurant->tables->first()->id,
            'guest_name' => 'Reconf Test',
            'guest_email' => 'reconf@test.pl',
            'guest_phone' => '+48500000004',
            'party_size' => 2,
            'starts_at' => Carbon::tomorrow()->setTime(18, 0),
            'ends_at' => Carbon::tomorrow()->setTime(19, 30),
            'status' => 'pending',
            'cancellation_token' => Str::uuid(),
            'reconfirmation_token' => $reconfToken,
            'reconfirmation_sent_at' => now(),
        ]);

        $response = $this->get("/book/test-restaurant/reconfirm/{$reconfToken}");

        $response->assertInertia(fn ($page) => $page->component('Booking/Reconfirmed'));
        $reservation->refresh();
        $this->assertNotNull($reservation->reconfirmed_at);
        $this->assertEquals('confirmed', $reservation->status);
    }
}
