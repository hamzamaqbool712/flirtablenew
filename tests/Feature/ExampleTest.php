<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $this->seed();
        foreach (['/', '/stories', '/stories?page=2', '/categories', '/categories/romance', '/premium', '/login', '/register', '/forgot-password', '/info/privacy', '/sitemap.xml', '/video'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
