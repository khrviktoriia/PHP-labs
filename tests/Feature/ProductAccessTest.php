<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_request_without_client_header_is_blocked_by_middleware(): void
    {
        $category = Category::factory()->create();

        $response = $this->postJson('/catalog', [
            'category_id' => $category->id,
            'name' => 'Ноутбук Dell XPS 15',
            'sku' => 'NB-DELL-15',
            'price' => 45000,
            'stock_quantity' => 5,
        ]);

        $response->assertStatus(403)
            ->assertJson([
                'status' => 'access_denied',
            ]);
    }

    public function test_request_with_valid_header_passes_middleware(): void
    {
        $category = Category::factory()->create();

        $response = $this->withHeaders([
            'X-App-Client' => 'AutomatedTestRunner',
        ])->postJson('/catalog', [
            'category_id' => $category->id,
            'name' => 'Ноутбук Dell XPS 15',
            'sku' => 'NB-DELL-15',
            'price' => 45000,
            'stock_quantity' => 5,
        ]);

        $response->assertStatus(201);
        $response->assertHeader('X-Security-Policy', 'Enforced');
    }
}
