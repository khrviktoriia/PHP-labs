<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_and_tags_pages_load_successfully(): void
    {
        Category::factory()->create(['name' => 'Периферія']);

        $this->get('/categories')->assertStatus(200)->assertSee('Периферія');
        $this->get('/tags')->assertStatus(200);
    }
}
