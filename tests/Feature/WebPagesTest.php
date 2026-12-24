<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Frontend pages are shells whose data loads from the API in the browser.
 */
class WebPagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_home_page_loads_the_random_book_component(): void
    {
        $this->get('/')->assertOk()->assertSee('x-data="randomBook"', false)->assertSee('API Docs');
    }

    public function test_book_pages_load_their_components(): void
    {
        $this->get('/books')->assertOk()->assertSee('x-data="bookBrowser"', false);
        $this->get('/books/20')->assertOk()->assertSee('x-data="bookDetail(20)"', false);
        $this->get('/stories/23')->assertOk()->assertSee('x-data="storyDetail(23)"', false);
    }

    public function test_docs_page_mounts_scalar_on_the_openapi_document(): void
    {
        $this->get('/docs')->assertOk()->assertSee('id="api-reference"', false)->assertSee('/openapi.yaml');
        $this->assertFileExists(public_path('openapi.yaml'));
    }

    public function test_v1_page_documents_the_original_paths(): void
    {
        $this->get('/v1')->assertOk()->assertSee('href="/api/books"', false);
        $this->get('/')->assertSee('href="'.url('/v1').'"', false);
    }

    /**
     * The frontend is built locally and committed, because production cannot run npm.
     */
    public function test_the_prebuilt_frontend_is_committed(): void
    {
        $manifest = public_path('build/manifest.json');
        $this->assertFileExists($manifest, 'Run `npm run build` and commit public/build.');

        $entries = json_decode(file_get_contents($manifest), true);
        foreach (['resources/css/app.css', 'resources/js/app.js', 'resources/js/docs.js'] as $entry) {
            $this->assertArrayHasKey($entry, $entries, "public/build is out of date: {$entry} is missing. Run `npm run build`.");
            $this->assertFileExists(public_path('build/'.$entries[$entry]['file']));
        }
    }

    public function test_non_numeric_ids_are_not_found(): void
    {
        $this->get('/books/abc')->assertNotFound();
    }
}
