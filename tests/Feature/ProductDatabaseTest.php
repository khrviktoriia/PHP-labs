<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_fetch_products_with_relations(): void
    {
        $category = Category::factory()->create(['name' => 'Смартфони']);
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'iPhone 15',
            'is_active' => true,
        ]);

        $response = $this->get('/catalog');

        $response->assertStatus(200)
            ->assertSee('iPhone 15')
            ->assertSee('Смартфони');
    }

    public function test_can_create_product_with_category_and_tags_in_database(): void
    {
        $category = Category::factory()->create();
        $tags = Tag::factory()->count(2)->create();

        $payload = [
            'category_id' => $category->id,
            'name' => 'Бездротові навушники',
            'sku' => 'AUDIO-0099',
            'price' => 3200.50,
            'tags' => $tags->pluck('id')->toArray(),
        ];

        $user = User::factory()->create();
        $response = $this->actingAs($user)->post('/catalog', $payload);

        $response->assertRedirect(route('catalog.index'));

        $this->assertDatabaseHas('products', [
            'sku' => 'AUDIO-0099',
            'name' => 'Бездротові навушники',
            'category_id' => $category->id,
        ]);

        $product = Product::where('sku', 'AUDIO-0099')->firstOrFail();
        foreach ($tags as $tag) {
            $this->assertDatabaseHas('product_tag', [
                'product_id' => $product->id,
                'tag_id' => $tag->id,
            ]);
        }
    }
}
