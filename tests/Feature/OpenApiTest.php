<?php

namespace Tests\Feature;

use App\Support\Sandbox;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Testing\TestResponse;
use Osteel\OpenApi\Testing\Validator;
use Osteel\OpenApi\Testing\ValidatorBuilder;
use Symfony\Component\Yaml\Yaml;

/**
 * public/openapi.yaml must describe every API route, and real responses must match it.
 */
class OpenApiTest extends ApiTestCase
{
    private const SPEC = 'openapi.yaml';

    private const PREFIX = 'api/v2';

    private static ?Validator $validator = null;

    private function validator(): Validator
    {
        return self::$validator ??= ValidatorBuilder::fromYamlFile(public_path(self::SPEC))->getValidator();
    }

    /**
     * @return array<string, true> "METHOD /path" for every API route
     */
    private function routeOperations(): array
    {
        $operations = [];

        /** @var RoutingRoute $route */
        foreach (Route::getRoutes() as $route) {
            if (! str_starts_with($route->uri(), self::PREFIX)) {
                continue;
            }

            $path = substr($route->uri(), strlen(self::PREFIX)) ?: '/';
            $path = $path === '/' ? $path : rtrim($path, '/');

            foreach (array_diff($route->methods(), ['HEAD']) as $method) {
                $operations["{$method} {$path}"] = true;
            }
        }

        return $operations;
    }

    /**
     * @return array<string, true>
     */
    private function specOperations(): array
    {
        $spec = Yaml::parseFile(public_path(self::SPEC));
        $operations = [];

        foreach ($spec['paths'] as $path => $item) {
            foreach (array_intersect(array_keys($item), ['get', 'post', 'put', 'patch', 'delete']) as $method) {
                $operations[strtoupper($method).' '.$path] = true;
            }
        }

        return $operations;
    }

    public function test_every_route_is_documented_and_every_operation_exists(): void
    {
        $routes = array_keys($this->routeOperations());
        $documented = array_keys($this->specOperations());

        $this->assertSame([], array_values(array_diff($routes, $documented)), 'Routes missing from openapi.yaml');
        $this->assertSame([], array_values(array_diff($documented, $routes)), 'openapi.yaml operations with no route');
    }

    /**
     * Validate a response against the operation for a concrete path such as /books/20.
     */
    private function assertMatchesSpec(TestResponse $response, string $method, string $path): void
    {
        $template = preg_replace(['#/random/\d+#', '#/\d+#'], ['/random/{limit}', '/{id}'], $path);

        $this->assertTrue(
            $this->validator()->validate($response->baseResponse, $template, strtolower($method)),
            "{$method} {$path} ({$response->status()}) does not match the spec",
        );
    }

    public function test_read_responses_match_the_spec(): void
    {
        $requests = [
            '/books', '/books?sort=-year_published', '/books/random', '/books/20', '/books/20/stories',
            '/books/1/characters', '/books/20/quotes', '/books/9999', '/books?sort=nope',
            '/stories', '/stories/23', '/stories/23/characters', '/stories/23/quotes', '/stories/9999',
            '/characters', '/characters/1', '/characters/1/books', '/characters/1/stories', '/characters/9999/stories', '/characters/9999',
            '/quotes', '/quotes?text=think', '/quotes/1', '/quotes/random/3', '/quotes/random/99',
            '/quotes/quiz', '/qotd',
        ];

        foreach ($requests as $uri) {
            $response = $this->getJson('/'.self::PREFIX.$uri);
            $this->assertMatchesSpec($response, 'GET', parse_url($uri, PHP_URL_PATH));
        }
    }

    /**
     * Every success example shown in the docs, as [path, method, status, value, truncated, operation].
     *
     * @return list<array{string, string, int, array<string, mixed>, bool, array<string, mixed>}>
     */
    private function responseExamples(): array
    {
        $spec = Yaml::parseFile(public_path(self::SPEC));
        $examples = [];

        foreach ($spec['paths'] as $path => $item) {
            foreach (array_intersect(array_keys($item), ['get', 'post', 'put', 'patch', 'delete']) as $method) {
                $operation = $item[$method] + ['pathParameters' => $item['parameters'] ?? []];

                foreach ($operation['responses'] as $status => $response) {
                    $content = $response['content']['application/json'] ?? null;
                    if ($status >= 300 || $content === null) {
                        continue;
                    }

                    if (isset($content['example'])) {
                        $examples[] = [$path, $method, (int) $status, $content['example'], false, $operation];
                    }
                    foreach ($content['examples'] ?? [] as $example) {
                        $examples[] = [$path, $method, (int) $status, $example['value'], true, $operation];
                    }
                }
            }
        }

        return $examples;
    }

    /**
     * The example request for an operation, built from its documented parameter examples.
     *
     * @param  array<string, mixed>  $operation
     */
    private function exampleUri(string $path, array $operation): string
    {
        $spec = Yaml::parseFile(public_path(self::SPEC));
        $query = [];

        foreach ([...$operation['pathParameters'], ...($operation['parameters'] ?? [])] as $parameter) {
            if (isset($parameter['$ref'])) {
                $parameter = $spec['components']['parameters'][basename($parameter['$ref'])];
            }
            if (! array_key_exists('example', $parameter)) {
                continue;
            }
            if ($parameter['in'] === 'path') {
                $path = str_replace('{'.$parameter['name'].'}', (string) $parameter['example'], $path);
            } else {
                $query[$parameter['name']] = $parameter['example'];
            }
        }

        return '/'.self::PREFIX.$path.($query ? '?'.http_build_query($query) : '');
    }

    public function test_every_success_response_has_an_example_that_matches_the_spec(): void
    {
        $examples = $this->responseExamples();
        $this->assertCount(count($this->specOperations()), collect($examples)->unique(fn (array $e) => $e[1].' '.$e[0]));

        foreach ($examples as [$path, $method, $status, $value]) {
            $this->assertTrue(
                $this->validator()->validate(new JsonResponse($value, $status), $path, $method),
                "The example for {$method} {$path} does not match the spec",
            );
        }
    }

    public function test_read_examples_are_the_real_responses_to_the_example_requests(): void
    {
        $random = ['randomBook', 'randomQuotes', 'quoteQuiz', 'quoteOfTheDay'];

        foreach ($this->responseExamples() as [$path, $method, , $value, $truncated, $operation]) {
            if ($method !== 'get' || in_array($operation['operationId'], $random, true) || $path === '/sandbox') {
                continue;
            }

            $uri = $this->exampleUri($path, $operation);
            $actual = $this->getJson($uri)->assertOk()->json();
            if ($truncated) {
                $actual['data'] = array_slice($actual['data'], 0, count($value['data']));
            }

            $this->assertSame($value, $actual, "The example for GET {$uri} is not its real response");
        }
    }

    public function test_sandbox_and_write_responses_match_the_spec(): void
    {
        $dir = storage_path('framework/testing/sandbox-openapi');
        config(['sandbox.path' => $dir]);

        try {
            $created = $this->postJson('/api/v2/sandbox');
            $this->assertMatchesSpec($created, 'POST', '/sandbox');
            $headers = [Sandbox::HEADER => $created->json('data.token')];

            $write = fn (string $method, string $path, array $data = []) => $this->assertMatchesSpec(
                $this->json($method, '/api/v2'.$path, $data, $headers), $method, $path,
            );

            $this->assertMatchesSpec($this->getJson('/api/v2/sandbox', $headers), 'GET', '/sandbox');
            $this->assertMatchesSpec($this->getJson('/api/v2/books', [Sandbox::HEADER => 'bad']), 'GET', '/books');
            $this->assertMatchesSpec($this->postJson('/api/v2/books', []), 'POST', '/books');

            $write('POST', '/books', ['title' => 'New', 'year_published' => 2026, 'description' => 'D']);
            $write('POST', '/books', []);
            $write('PUT', '/books/1', ['title' => 'T', 'year_published' => 1937, 'description' => 'D']);
            $write('PATCH', '/books/1', ['title' => 'Patched']);
            $write('PATCH', '/books/9999', ['title' => 'Missing']);
            $write('POST', '/stories', ['title' => 'S', 'description' => 'D', 'book_id' => 1]);
            $write('PUT', '/stories/1', ['title' => 'S', 'description' => 'D', 'book_id' => 2]);
            $write('PATCH', '/stories/1', ['title' => 'S2']);
            $write('POST', '/quotes', ['text' => 'Q', 'story_id' => 23]);
            $write('PUT', '/quotes/1', ['text' => 'Q', 'story_id' => 1]);
            $write('PATCH', '/quotes/1', ['text' => 'Q2']);
            $write('POST', '/characters', ['name' => 'C', 'description' => 'D', 'book_ids' => [1]]);
            $write('PUT', '/characters/1', ['name' => 'C', 'description' => 'D']);
            $write('PATCH', '/characters/1', ['name' => 'C2', 'story_ids' => [1, 5]]);
            $write('DELETE', '/quotes/2');
            $write('DELETE', '/characters/2');
            $write('DELETE', '/stories/2');
            $write('DELETE', '/books/3');
            $write('DELETE', '/sandbox');
        } finally {
            File::deleteDirectory($dir);
        }
    }
}
