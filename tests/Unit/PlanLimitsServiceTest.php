<?php

namespace Tests\Unit;

use App\Models\Table;
use App\Services\PlanLimitsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\SetupTestData;

class PlanLimitsServiceTest extends TestCase
{
    use RefreshDatabase, SetupTestData;

    protected PlanLimitsService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setupTestData();
        $this->service = app(PlanLimitsService::class);
    }

    public function test_can_add_table_under_limit(): void
    {
        $this->assertTrue($this->service->canAddTable($this->restaurant));
    }

    public function test_cannot_add_table_at_limit(): void
    {
        // Already 3 tables, limit is 5, add 2 more
        Table::factory()->count(2)->create([
            'restaurant_id' => $this->restaurant->id,
            'is_active' => true,
        ]);

        $this->assertFalse($this->service->canAddTable($this->restaurant));
    }

    public function test_unlimited_tables_on_pro(): void
    {
        $this->restaurant->subscription->update(['plan_id' => $this->proPlan->id]);

        Table::factory()->count(50)->create([
            'restaurant_id' => $this->restaurant->id,
            'is_active' => true,
        ]);

        $this->assertTrue($this->service->canAddTable($this->restaurant));
    }

    public function test_can_accept_reservation(): void
    {
        $this->assertTrue($this->service->canAcceptReservation($this->restaurant));
    }

    public function test_white_label_disabled_on_starter(): void
    {
        $this->assertFalse($this->service->canUseWhiteLabel($this->restaurant));
    }

    public function test_white_label_enabled_on_pro(): void
    {
        $this->restaurant->subscription->update(['plan_id' => $this->proPlan->id]);

        $this->assertTrue($this->service->canUseWhiteLabel($this->restaurant));
    }

    public function test_guest_crm_disabled_on_starter(): void
    {
        $this->assertFalse($this->service->canUseGuestCrm($this->restaurant));
    }

    public function test_guest_crm_enabled_on_pro(): void
    {
        $this->restaurant->subscription->update(['plan_id' => $this->proPlan->id]);

        $this->assertTrue($this->service->canUseGuestCrm($this->restaurant));
    }

    public function test_reconfirmation_disabled_on_starter(): void
    {
        $this->assertFalse($this->service->canUseReconfirmation($this->restaurant));
    }

    public function test_get_limits_info(): void
    {
        $info = $this->service->getLimitsInfo($this->restaurant);

        $this->assertEquals(3, $info['tables_used']);
        $this->assertEquals(5, $info['tables_limit']);
        $this->assertEquals('Starter', $info['plan_name']);
        $this->assertFalse($info['guest_crm']);
    }
}
