<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Product;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendProductCreatedNotificationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Product $product
    ) {}

    public function handle(): void
    {
        Log::info('Створено новий товар у системі', [
            'product_id' => $this->product->id,
            'name' => $this->product->name,
        ]);
    }
}
