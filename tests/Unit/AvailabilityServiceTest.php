<?php

namespace Tests\Unit;

use App\Models\BlockedPeriod;
use App\Models\Reservation;
use App\Services\AvailabilityService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;
use Tests\Traits\SetupTestData;

class AvailabilityServiceTest extends TestCase
{
    use RefreshDatabase, SetupTestData;

    protected AvailabilityService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setupTestData();
        $this->service = app(AvailabilityService::class);
    }

    public function test_returns_slots_for_open_day(): void
    {
        $tomorrow = Carbon::tomorrow();
        $slots = $this->service->getAvailableSlots($this->restaurant, $tomorrow, 2);

        $this->assertNotEmpty($slots);
        $this->assertContains('10:00', $slots);
        $this->assertContains('20:30', $slots);
    }

    public function test_returns_empty_for_closed_day(): void
    {
        $this->restaurant->openingHours()->where('day_of_week', 0)->update(['is_closed' => true]);

        // Find next Monday
        $monday = Carbon::now()->next(Carbon::MONDAY);
        $slots = $this->service->getAvailableSlots($this->restaurant, $monday, 2);

        $this->assertEmpty($slots);
    }

    public function test_blocked_period_removes_slots(): void
    {
        $tomorrow = Carbon::tomorrow();

        BlockedPeriod::create([
            'restaurant_id' => $this->restaurant->id,
            'starts_at' => $tomorrow->copy()->setTime(12, 0)->timezone($this->restaurant->timezone)->utc(),
            'ends_at' => $tomorrow->copy()->setTime(15, 0)->timezone($this->restaurant->timezone)->utc(),
        ]);

        $slots = $this->service->getAvailableSlots($this->restaurant, $tomorrow, 2);

        $this->assertNotContains('12:00', $slots);
        $this->assertNotContains('13:00', $slots);
        $this->assertContains('10:00', $slots);
        $this->assertContains('16:00', $slots);
    }

    public function test_full_slot_not_available(): void
    {
        $tomorrow = Carbon::tomorrow();
        $slotTime = $tomorrow->copy()->setTime(18, 0)->timezone($this->restaurant->timezone)->utc();

        // Fill all tables at 18:00
        foreach ($this->restaurant->tables as $table) {
            Reservation::create([
                'restaurant_id' => $this->restaurant->id,
                'table_id' => $table->id,
                'guest_name' => 'Test',
                'guest_email' => "test{$table->id}@example.com",
                'guest_phone' => '+48500000' . $table->id,
                'party_size' => 2,
                'starts_at' => $slotTime,
                'ends_at' => $slotTime->copy()->addMinutes(90),
                'status' => 'confirmed',
                'cancellation_token' => Str::uuid(),
            ]);
        }

        $slots = $this->service->getAvailableSlots($this->restaurant, $tomorrow, 2);

        $this->assertNotContains('18:00', $slots);
        $this->assertContains('10:00', $slots);
    }

    public function test_find_available_table_returns_smallest_fit(): void
    {
        $tomorrow = Carbon::tomorrow();
        $startsAt = $tomorrow->copy()->setTime(18, 0)->timezone($this->restaurant->timezone)->utc();

        $table = $this->service->findAvailableTable($this->restaurant, $startsAt, 2);

        $this->assertNotNull($table);
    }

    public function test_find_available_table_returns_null_when_full(): void
    {
        $tomorrow = Carbon::tomorrow();
        $startsAt = $tomorrow->copy()->setTime(18, 0)->timezone($this->restaurant->timezone)->utc();

        foreach ($this->restaurant->tables as $table) {
            Reservation::create([
                'restaurant_id' => $this->restaurant->id,
                'table_id' => $table->id,
                'guest_name' => 'Test',
                'guest_email' => "test{$table->id}@example.com",
                'guest_phone' => '+48500000' . $table->id,
                'party_size' => 2,
                'starts_at' => $startsAt,
                'ends_at' => $startsAt->copy()->addMinutes(90),
                'status' => 'confirmed',
                'cancellation_token' => Str::uuid(),
            ]);
        }

        $result = $this->service->findAvailableTable($this->restaurant, $startsAt, 2);

        $this->assertNull($result);
    }

    public function test_is_open_at(): void
    {
        $tomorrow = Carbon::tomorrow();
        $openTime = $tomorrow->copy()->setTime(12, 0)->timezone($this->restaurant->timezone)->utc();
        $closedTime = $tomorrow->copy()->setTime(23, 0)->timezone($this->restaurant->timezone)->utc();

        $this->assertTrue($this->service->isOpenAt($this->restaurant, $openTime));
        $this->assertFalse($this->service->isOpenAt($this->restaurant, $closedTime));
    }
}
