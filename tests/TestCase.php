<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        // POST из Feature-тестов Breeze без CSRF-токена иначе получают 419 Page Expired (Laravel 13 — PreventRequestForgery).
        $this->withoutMiddleware(PreventRequestForgery::class);
    }
}
