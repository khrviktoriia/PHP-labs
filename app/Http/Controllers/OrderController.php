<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function summary(Request $request): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'total_orders' => 14,
            'pending_orders' => 3,
        ], 200);
    }
}
