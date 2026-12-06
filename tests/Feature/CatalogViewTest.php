<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_page_displays_entities(): void
    {
        Product::factory()->create(['name' => 'Унікальний Тестовий Товар']);

        $response = $this->get('/catalog');

        $response->assertStatus(200)
            ->assertSee('Унікальний Тестовий Товар');
    }

    public function test_create_form_validates_input(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/catalog', [
            'name' => '',
            'price' => 'invalid',
        ]);

        $response->assertSessionHasErrors(['name', 'sku', 'price', 'category_id']);
    }

    public function test_can_create_update_and_delete_product_via_forms(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $tag = Tag::factory()->create();

        $createResponse = $this->actingAs($user)->post('/catalog', [
            'name' => 'Ігрова миша Pro',
            'sku' => 'GM-PRO-777',
            'price' => 1999.99,
            'stock_quantity' => 10,
            'category_id' => $category->id,
            'tags' => [$tag->id],
        ]);

        $createResponse->assertRedirect(route('catalog.index'));
        $this->assertDatabaseHas('products', ['sku' => 'GM-PRO-777', 'user_id' => $user->id]);

        $product = Product::where('sku', 'GM-PRO-777')->firstOrFail();

        $updateResponse = $this->actingAs($user)->put("/catalog/{$product->id}", [
            'name' => 'Ігрова миша Pro V2',
            'sku' => 'GM-PRO-777',
            'price' => 2100.00,
            'stock_quantity' => 8,
            'category_id' => $category->id,
            'tags' => [],
        ]);

        $updateResponse->assertRedirect(route('catalog.index'));
        $this->assertDatabaseHas('products', ['name' => 'Ігрова миша Pro V2']);

        $deleteResponse = $this->actingAs($user)->delete("/catalog/{$product->id}");
        $deleteResponse->assertRedirect(route('catalog.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
