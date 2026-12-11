<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    private function createVariant(array $productOverrides = [], array $variantOverrides = []): ProductVariant
    {
        $category = Category::create([
            'name' => 'Stiker',
            'slug' => 'stiker-' . uniqid(),
            'is_active' => true,
        ]);

        $product = Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Stiker Vinyl',
            'description' => 'Deskripsi produk',
            'is_active' => true,
        ], $productOverrides));

        return ProductVariant::create(array_merge([
            'product_id' => $product->id,
            'size' => '5x5 cm',
            'material' => 'Vinyl Glossy',
            'price' => 3000,
            'stock' => 10,
        ], $variantOverrides));
    }

    public function test_guest_is_redirected_to_login_from_cart(): void
    {
        $this->get(route('cart.index'))->assertRedirect(route('login'));
        $this->post(route('cart.store'), [])->assertRedirect(route('login'));
    }

    public function test_non_customer_roles_cannot_access_cart(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $packer = User::factory()->create(['role' => 'packer']);

        $this->actingAs($admin)->get(route('cart.index'))->assertForbidden();
        $this->actingAs($packer)->get(route('cart.index'))->assertForbidden();
    }

    public function test_customer_can_add_variant_and_increment_existing_cart_item(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $variant = $this->createVariant([], ['stock' => 10]);

        $this->actingAs($customer)
            ->get(route('products.show', $variant->product))
            ->assertOk()
            ->assertSee('Tambah ke Keranjang');

        $this->actingAs($customer)
            ->post(route('cart.store'), [
                'product_variant_id' => $variant->id,
                'qty' => 3,
            ])
            ->assertRedirect(route('cart.index'));

        $this->actingAs($customer)
            ->post(route('cart.store'), [
                'product_variant_id' => $variant->id,
                'qty' => 4,
            ])
            ->assertRedirect(route('cart.index'));

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $customer->id,
            'product_variant_id' => $variant->id,
            'qty' => 7,
        ]);

        $this->actingAs($customer)
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee($variant->product->name)
            ->assertSee('Rp21.000');
    }

    public function test_customer_cannot_add_qty_exceeding_stock_or_inactive_product(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $variant = $this->createVariant([], ['stock' => 5]);
        $inactiveVariant = $this->createVariant(['is_active' => false], ['stock' => 5]);

        $this->actingAs($customer)
            ->post(route('cart.store'), [
                'product_variant_id' => $variant->id,
                'qty' => 6,
            ])
            ->assertSessionHasErrors('qty');

        $this->actingAs($customer)
            ->post(route('cart.store'), [
                'product_variant_id' => $inactiveVariant->id,
                'qty' => 1,
            ])
            ->assertSessionHasErrors('product_variant_id');

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_customer_can_update_and_delete_own_cart_item(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $variant = $this->createVariant([], ['stock' => 8]);

        $item = CartItem::create([
            'user_id' => $customer->id,
            'product_variant_id' => $variant->id,
            'qty' => 2,
        ]);

        $this->actingAs($customer)
            ->patch(route('cart.update', $item), ['qty' => 9])
            ->assertSessionHasErrors('qty');

        $this->actingAs($customer)
            ->patch(route('cart.update', $item), ['qty' => 5])
            ->assertRedirect(route('cart.index'));

        $this->assertDatabaseHas('cart_items', [
            'id' => $item->id,
            'qty' => 5,
        ]);

        $this->actingAs($customer)
            ->delete(route('cart.destroy', $item))
            ->assertRedirect(route('cart.index'));

        $this->assertDatabaseMissing('cart_items', ['id' => $item->id]);
    }

    public function test_customer_cannot_modify_another_customers_cart_item(): void
    {
        $owner = User::factory()->create(['role' => 'customer']);
        $other = User::factory()->create(['role' => 'customer']);
        $variant = $this->createVariant([], ['stock' => 10]);

        $item = CartItem::create([
            'user_id' => $owner->id,
            'product_variant_id' => $variant->id,
            'qty' => 2,
        ]);

        $this->actingAs($other)
            ->patch(route('cart.update', $item), ['qty' => 1])
            ->assertForbidden();

        $this->actingAs($other)
            ->delete(route('cart.destroy', $item))
            ->assertForbidden();

        $this->assertDatabaseHas('cart_items', [
            'id' => $item->id,
            'qty' => 2,
        ]);
    }
}
