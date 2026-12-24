<?php

namespace Tests\Feature;

use App\Support\ApiCache;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

/**
 * API reads are cached as serialized Eloquent models and collections.
 */
class ApiCacheTest extends ApiTestCase
{
    public function test_api_cache_setting_overrides_the_environment_default(): void
    {
        $this->app['env'] = 'local';
        config(['cache.api' => true]);
        $this->assertTrue(ApiCache::enabled());

        $this->app['env'] = 'production';
        config(['cache.api' => false]);
        $this->assertFalse(ApiCache::enabled());

        config(['cache.api' => null]);
        $this->assertTrue(ApiCache::enabled());
    }

    /**
     * Production stores (file, database, redis) serialize values, and only the classes in
     * cache.serializable_classes may be unserialized. Anything else comes back as
     * __PHP_Incomplete_Class, which only fails on the second, cached request.
     */
    public function test_every_read_returns_the_same_response_from_the_cache(): void
    {
        config(['cache.api' => true, 'cache.stores.array.serialize' => true]);
        Cache::forgetDriver('array');

        $checked = 0;

        /** @var RoutingRoute $route */
        foreach (Route::getRoutes() as $route) {
            $uri = $route->uri();
            if (! str_starts_with($uri, 'api/') || ! in_array('GET', $route->methods(), true)
                || preg_match('#random|quiz|sandbox#', $uri)) {
                continue;
            }

            $path = '/'.str_replace('{id}', '1', $uri);
            $first = $this->getJson($path)->assertOk()->getContent();
            $second = $this->getJson($path)->assertOk()->getContent();

            $this->assertStringNotContainsString('__PHP_Incomplete_Class', $second, "GET {$path} from the cache");
            $this->assertSame($first, $second, "GET {$path} differs when served from the cache");
            $checked++;
        }

        $this->assertGreaterThan(30, $checked);
    }
}
