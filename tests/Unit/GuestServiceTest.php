<?php

namespace Tests\Unit;

use App\Models\Guest;
use App\Models\Reservation;
use App\Services\GuestService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;
use Tests\Traits\SetupTestData;

class GuestServiceTest extends TestCase
{
    use RefreshDatabase, SetupTestData;

    protected GuestService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setupTestData();
        $this->service = app(GuestService::class);
    }

    public function test_creates_new_guest(): void
    {
        $guest = $this->service->findOrCreateForReservation($this->restaurant, [
            'guest_name' => 'Jan Testowy',
            'guest_email' => 'jan@test.pl',
            'guest_phone' => '+48501234567',
        ]);

        $this->assertDatabaseHas('guests', [
            'restaurant_id' => $this->restaurant->id,
            'email' => 'jan@test.pl',
        ]);
    }

    public function test_finds_existing_guest_by_email(): void
    {
        Guest::factory()->create([
            'restaurant_id' => $this->restaurant->id,
            'email' => 'jan@test.pl',
            'name' => 'Old Name',
        ]);

        $guest = $this->service->findOrCreateForReservation($this->restaurant, [
            'guest_name' => 'New Name',
            'guest_email' => 'jan@test.pl',
            'guest_phone' => '+48501234567',
        ]);

        $this->assertEquals('New Name', $guest->name);
        $this->assertEquals(1, $this->restaurant->guests()->where('email', 'jan@test.pl')->count());
    }

    public function test_updates_stats_after_reservation(): void
    {
        $guest = Guest::factory()->create([
            'restaurant_id' => $this->restaurant->id,
            'visit_count' => 0,
        ]);

        $reservation = Reservation::create([
            'restaurant_id' => $this->restaurant->id,
            'guest_id' => $guest->id,
            'guest_name' => $guest->name,
            'guest_email' => $guest->email,
            'guest_phone' => $guest->phone,
            'party_size' => 4,
            'starts_at' => now()->addDay(),
            'ends_at' => now()->addDay()->addMinutes(90),
            'status' => 'pending',
            'cancellation_token' => Str::uuid(),
        ]);

        $this->service->updateStatsAfterReservation($guest, $reservation);

        $guest->refresh();
        $this->assertEquals(1, $guest->visit_count);
        $this->assertNotNull($guest->last_visit_at);
    }

    public function test_increment_no_show_count(): void
    {
        $guest = Guest::factory()->create([
            'restaurant_id' => $this->restaurant->id,
            'no_show_count' => 0,
        ]);

        $this->service->incrementNoShowCount($guest);

        $this->assertEquals(1, $guest->fresh()->no_show_count);
    }

    public function test_auto_blacklist_after_threshold(): void
    {
        $this->restaurant->update(['auto_blacklist_after_no_shows' => 2]);

        $guest = Guest::factory()->create([
            'restaurant_id' => $this->restaurant->id,
            'no_show_count' => 0,
        ]);

        $this->service->incrementNoShowCount($guest);
        $this->assertNotContains('blacklist', $guest->fresh()->tags ?? []);

        $this->service->incrementNoShowCount($guest);
        $this->assertContains('blacklist', $guest->fresh()->tags);
    }

    public function test_is_blacklisted(): void
    {
        Guest::factory()->create([
            'restaurant_id' => $this->restaurant->id,
            'email' => 'bad@test.pl',
            'tags' => ['blacklist'],
        ]);

        $this->assertTrue($this->service->isBlacklisted($this->restaurant, 'bad@test.pl', '+48000000000'));
        $this->assertFalse($this->service->isBlacklisted($this->restaurant, 'good@test.pl', '+48111111111'));
    }
}
