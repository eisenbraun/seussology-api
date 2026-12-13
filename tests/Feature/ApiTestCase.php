<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

abstract class ApiTestCase extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    /** GET an /api/v2 path and assert the success envelope. */
    protected function getOk(string $path): TestResponse
    {
        return $this->getJson("/api/v2/{$path}")
            ->assertOk()
            ->assertJsonPath('status', 200)
            ->assertJsonStructure(['status', 'data']);
    }

    protected function assertNotFoundEnvelope(string $path): void
    {
        $this->getJson("/api/v2/{$path}")
            ->assertNotFound()
            ->assertExactJson(['status' => 404, 'message' => 'Resource not found']);
    }
}
