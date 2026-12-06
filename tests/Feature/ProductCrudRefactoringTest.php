<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Jobs\SendProductCreatedNotificationJob;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductCrudRefactoringTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_product_with_tags_and_dispatch_job(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $category = Category::factory()->create();
        $tags = Tag::factory()->count(2)->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/products', [
            'name' => 'Архітектурний курс Laravel',
            'price' => 1250.50,
            'category_id' => $category->id,
            'tags' => $tags->pluck('id')->toArray(),
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Архітектурний курс Laravel');

        $this->assertDatabaseHas('products', [
            'name' => 'Архітектурний курс Laravel',
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseCount('product_tag', 2);

        Queue::assertPushed(SendProductCreatedNotificationJob::class);
    }

    public function test_web_and_api_controllers_produce_identical_database_state(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $category = Category::factory()->create();

        // 1. Створення через Web-маршрут (сесійна автентифікація)
        $webResponse = $this->actingAs($user)->post('/catalog', [
            'name' => 'Товар через Web',
            'price' => 500.00,
            'category_id' => $category->id,
        ]);

        $webResponse->assertRedirect();

        // 2. Створення через API-маршрут (токен Sanctum)
        Sanctum::actingAs($user);
        $apiResponse = $this->postJson('/api/v1/products', [
            'name' => 'Товар через API',
            'price' => 750.00,
            'category_id' => $category->id,
        ]);

        $apiResponse->assertStatus(201);

        $this->assertDatabaseCount('products', 2);
        Queue::assertPushed(SendProductCreatedNotificationJob::class, 2);
    }
}
