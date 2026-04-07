<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\SetupTestData;

class AdminRestaurantTest extends TestCase
{
    use RefreshDatabase, SetupTestData;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setupTestData();
    }

    public function test_admin_can_list_restaurants(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.restaurants.index'))
            ->assertOk();
    }

    public function test_admin_can_view_restaurant(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.restaurants.show', $this->restaurant->id))
            ->assertOk();
    }

    public function test_admin_can_assign_plan(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.restaurants.assign-plan', $this->restaurant->id), [
                'plan_id' => $this->proPlan->id,
            ])
            ->assertRedirect();

        $this->assertEquals($this->proPlan->id, $this->restaurant->fresh()->subscription->plan_id);
        $this->assertTrue($this->restaurant->fresh()->is_active);
    }

    public function test_admin_can_remove_plan(): void
    {
        $this->actingAs($this->admin)
            ->delete(route('admin.restaurants.remove-plan', $this->restaurant->id))
            ->assertRedirect();

        $this->assertFalse($this->restaurant->fresh()->is_active);
        $this->assertEquals('cancelled', $this->restaurant->fresh()->subscription->status);
    }

    public function test_admin_can_cancel_plan(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.restaurants.cancel-plan', $this->restaurant->id))
            ->assertRedirect();

        $this->assertEquals('pending_cancellation', $this->restaurant->fresh()->subscription->status);
    }

    public function test_admin_can_toggle_active(): void
    {
        $this->actingAs($this->admin)
            ->patch(route('admin.restaurants.toggle-active', $this->restaurant->id))
            ->assertRedirect();

        $this->assertFalse($this->restaurant->fresh()->is_active);
    }

    public function test_admin_can_impersonate(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.impersonate.start', $this->restaurant->id))
            ->assertRedirect(route('dashboard'));
    }

    public function test_owner_cannot_access_admin(): void
    {
        $this->actingAs($this->owner)
            ->get(route('admin.restaurants.index'))
            ->assertForbidden();
    }
}
