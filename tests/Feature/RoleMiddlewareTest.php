<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_on_role_protected_routes(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('packer.orders.index'))->assertRedirect(route('login'));
    }

    public function test_admin_can_access_admin_route_and_is_forbidden_from_packer_route(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('packer.orders.index'))->assertForbidden();
    }

    public function test_packer_can_access_packer_route_and_is_forbidden_from_admin_route(): void
    {
        $packer = User::factory()->create(['role' => 'packer']);

        $this->actingAs($packer)->get(route('packer.orders.index'))->assertOk();
        $this->actingAs($packer)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_customer_is_forbidden_from_admin_and_packer_routes(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($customer)->get(route('packer.orders.index'))->assertForbidden();
    }
}
