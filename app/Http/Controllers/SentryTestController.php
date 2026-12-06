<?php

declare(strict_types=1);

namespace App\Http\Controllers;

class SentryTestController extends Controller
{
    public function __invoke(): never
    {
        if (! app()->isLocal()) {
            abort(404);
        }

        throw new \RuntimeException('Тестовий виняток для перевірки інтеграції Sentry (ЛР №9)');
    }
}
