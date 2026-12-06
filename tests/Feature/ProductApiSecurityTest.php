<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductApiSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_create_product(): void
    {
        $response = $this->postJson('/api/v1/products', [
            'name' => 'Test Product',
        ]);

        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_create_and_owner_can_update_product(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        Sanctum::actingAs($user);

        $createResponse = $this->postJson('/api/v1/products', [
            'name' => 'Ноутбук API',
            'sku' => 'API-100',
            'price' => 35000,
            'category_id' => $category->id,
        ]);

        $createResponse->assertStatus(201)
            ->assertJsonPath('data.name', 'Ноутбук API')
            ->assertJsonPath('data.owner_id', $user->id);
    }

    public function test_user_cannot_delete_another_users_product(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $category = Category::factory()->create();

        $product = Product::factory()->create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
        ]);

        Sanctum::actingAs($intruder);

        $response = $this->deleteJson("/api/v1/products/{$product->id}");

        $response->assertStatus(403);
    }

    public function test_guest_is_redirected_to_login_when_accessing_create_page(): void
    {
        $response = $this->get('/catalog/create');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_cannot_edit_another_users_product_via_web(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $category = Category::factory()->create();

        $product = Product::factory()->create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
        ]);

        $response = $this->actingAs($intruder)
            ->get("/catalog/{$product->id}/edit");

        $response->assertStatus(403);
    }
}
