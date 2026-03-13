<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    // ── User Product Tests ────────────────────────────────────────────────────

    public function test_user_can_view_their_products(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->get(route('products.index'))
            ->assertStatus(200)
            ->assertSee($product->name);
    }

    public function test_user_can_create_a_product(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('products.store'), [
            'name'        => 'Test Product',
            'description' => 'A great product',
            'price'       => 29.99,
        ])->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', [
            'user_id' => $user->id,
            'name'    => 'Test Product',
        ]);
    }

    public function test_user_can_update_their_own_product(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)->put(route('products.update', $product), [
            'name'        => 'Updated Name',
            'description' => 'Updated description',
            'price'       => 49.99,
        ])->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', [
            'id'   => $product->id,
            'name' => 'Updated Name',
        ]);
    }

    public function test_user_cannot_update_another_users_product(): void
    {
        $user    = User::factory()->create();
        $other   = User::factory()->create();
        $product = Product::factory()->create(['user_id' => $other->id]);

        $this->actingAs($user)->put(route('products.update', $product), [
            'name'        => 'Stolen Name',
            'description' => 'Stolen description',
            'price'       => 9.99,
        ])->assertForbidden();
    }

    public function test_user_can_delete_their_own_product(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_user_cannot_delete_another_users_product(): void
    {
        $user    = User::factory()->create();
        $other   = User::factory()->create();
        $product = Product::factory()->create(['user_id' => $other->id]);

        $this->actingAs($user)
            ->delete(route('products.destroy', $product))
            ->assertForbidden();
    }

    // ── Admin Tests ───────────────────────────────────────────────────────────

    public function test_admin_can_view_all_products(): void
    {
        $admin   = User::factory()->admin()->create();
        $product = Product::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.products.index'))
            ->assertStatus(200)
            ->assertSee($product->name);
    }

    public function test_admin_can_delete_any_product(): void
    {
        $admin   = User::factory()->admin()->create();
        $product = Product::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_non_admin_cannot_access_admin_routes(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.products.index'))
            ->assertForbidden();
    }
}
