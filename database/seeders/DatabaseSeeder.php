<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $tags = Tag::factory()->count(10)->create();

        Category::factory()
            ->count(5)
            ->has(
                Product::factory()
                    ->count(8)
                    ->hasAttached($tags->random(2))
            )
            ->create();
    }
}
