<?php

namespace Tests\Feature;

use App\Support\ApiCache;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class GeneralTest extends TestCase
{
    public function test_home_page_renders(): void
    {
        $this->get('/')->assertOk()->assertSee('/api/v2/books');
    }

    public function test_unversioned_api_paths_are_gone(): void
    {
        $this->getJson('/api/books')->assertNotFound()->assertJsonPath('status', 404);
    }

    public function test_cache_is_bypassed_in_local_environment(): void
    {
        $this->app['env'] = 'local';
        ApiCache::remember('probe', fn () => 'first');

        $this->assertFalse(ApiCache::enabled());
        $this->assertFalse(Cache::has('probe'));
    }

    public function test_cache_is_used_outside_local_environment(): void
    {
        $this->app['env'] = 'production';

        $this->assertSame('first', ApiCache::remember('probe', fn () => 'first'));
        $this->assertSame('first', ApiCache::remember('probe', fn () => 'second'));
    }
}
