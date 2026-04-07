<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\SetupTestData;

class AuthTest extends TestCase
{
    use RefreshDatabase, SetupTestData;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setupTestData();
    }

    public function test_owner_login_redirects_to_dashboard(): void
    {
        $this->post('/login', [
            'email' => $this->owner->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));
    }

    public function test_admin_without_restaurant_redirects_to_admin(): void
    {
        $this->actingAs($this->admin)
            ->get(route('dashboard'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_blocked_user_cannot_access(): void
    {
        $this->owner->update(['is_blocked' => true]);

        $this->actingAs($this->owner)
            ->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_no_subscription_redirects_to_subscription(): void
    {
        $this->restaurant->subscription->delete();

        $this->actingAs($this->owner)
            ->get(route('reservations.index'))
            ->assertRedirect(route('subscription'));
    }
}
