# Seussology API

The Seussology API is a RESTful web service to obtain information about books written by Theodore Geisel, better known as Dr. Seuss.

Version 2.0 runs on Laravel 13 and serves every endpoint under `/api/v2`. [Version 1](#version-1) is still served at its original paths.

## Setup

Requires PHP 8.4.1+ (with `pdo_sqlite` for the sandbox), Composer and MySQL. Node 20+ is only needed to change the frontend: the built CSS and JavaScript are committed in `public/build`.

```sh
composer install
cp .env.example .env        # set DB_* for your MySQL database
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

To work on the frontend, run `npm install`, then `npm run dev` while editing. Before committing, run `npm run build` and commit `public/build` with your changes.

Run the tests (SQLite in memory, no MySQL needed):

```sh
php artisan test
```

### Caching

API reads are cached by `App\Support\ApiCache`. Caching is **skipped when `APP_ENV=local`**, so data changes show up immediately during development; set `API_CACHE=true` in `.env` to test caching locally (or `API_CACHE=false` to turn it off elsewhere). In other environments, results are cached forever (the quote of the day until midnight). Sandbox requests never use the cache.

The cache stores Eloquent models and collections. For safety, `config/cache.php` only allows the classes listed in `serializable_classes` to be restored from the cache: if the API starts caching a new class (a new model, for example), add it there, or it comes back broken on the second request. `ApiCacheTest` checks every read endpoint from the cache.

After changing data or deploying, run:

```sh
php artisan cache:clear
```

## Frontend

The site is built with Blade, [Alpine.js](https://alpinejs.dev) and Tailwind CSS v4 (via Vite). The Blade views are only shells: every page loads its data in the browser from `/api/v2`, through `resources/js/api.js`.

| Page | Shows |
| --- | --- |
| `/` | A random book with its cover, characters and quotes, plus the JSON and `fetch()` code for each request |
| `/books` | All books, with title search and sorting |
| `/books/{id}` | A book with its stories, characters and quotes |
| `/stories/{id}` | A story, its book and its quotes |
| `/docs` | Interactive API docs |

### API docs

`public/openapi.yaml` is the hand-written OpenAPI 3.1 description of the API. `/docs` renders it with [Scalar](https://scalar.com), which shows a JavaScript `fetch` example for every operation and can send test requests. `tests/Feature/OpenApiTest.php` fails if a route is missing from the file, or if a real response doesn't match it, so update the file whenever an endpoint changes.

## Sandbox (simulated writes)

For teaching, the API accepts `POST`, `PUT`, `PATCH` and `DELETE` without ever changing the real data:

1. `POST /api/v2/sandbox` returns a `token`, valid for 24 hours.
2. Requests that send it in the `X-Sandbox-Token` header (reads included) use a private SQLite copy of the seeded data in `storage/app/sandbox/`.
3. Write requests without a token get a `403`. Requests without the header always see the real data.

Limits are in `config/sandbox.php`: 24-hour lifetime, 500 sandboxes, 500 rows per table, 10 new sandboxes per hour per IP, 60 writes per minute per token. Deleting a book also deletes its stories, quotes and character links; deleting a story deletes its quotes.

Note that `/books` only lists books with a cover, so a sandbox book created without `book_cover` only appears at `/books/{id}`.

```sh
php artisan sandbox:template   # rebuild the template copy (after changing migrations or seeders)
php artisan sandbox:prune      # delete expired sandboxes (scheduled hourly)
```

## Deploying

- The server needs no Node or npm: the frontend is prebuilt in `public/build`. After changing anything in `resources/css`, `resources/js`, `resources/views` or `vite.config.js`, run `npm run build` locally and commit `public/build` with the change. Never deploy `public/hot` (it only exists while `npm run dev` is running, and is ignored by git).
- Run `composer install --no-dev`, `php artisan migrate --force` (or `migrate:fresh --seed`), `php artisan sandbox:template` and `php artisan cache:clear` on each deploy.
- Run the scheduler (`php artisan schedule:run` every minute) so expired sandboxes are pruned.
- Sandboxes are files on local disk: run a single app instance with a writable `storage/`. On hosts with an ephemeral disk, sandboxes are lost on restart, which is fine for their purpose.

## Response format

Successful responses:

```json
{ "status": 200, "data": { } }
```

Errors:

```json
{ "status": 404, "message": "Resource not found" }
{ "status": 422, "message": "...", "errors": { "field": ["..."] } }
```

## Endpoints

Read endpoints, all prefixed with `/api/v2`:

| Path | Description |
| --- | --- |
| `/books` | Books with a cover. Filter by `title`, `title_sort`, `year_published`, `description` (case-insensitive, all must match). Sort with `sort=title`, `sort=-year_published`, etc. (`id`, `title`, `title_sort`, `year_published`) |
| `/books/random` | A random book with a cover |
| `/books/{id}` | A single book |
| `/books/{id}/stories` | Stories in a book (collections hold several) |
| `/books/{id}/characters` | Characters in a book |
| `/books/{id}/quotes` | Quotes from a book |
| `/stories` | All stories, with their book |
| `/stories/{id}` | A single story, with its book |
| `/stories/{id}/characters` | Characters in a story |
| `/stories/{id}/quotes` | Quotes from a story |
| `/characters` | All characters, in order of first appearance |
| `/characters/{id}` | A single character |
| `/characters/{id}/books` | Books a character appears in |
| `/characters/{id}/stories` | Stories a character appears in, with their book |
| `/quotes` | All quotes, with their book and story. Filter with `text` |
| `/quotes/{id}` | A single quote |
| `/quotes/random/{limit}` | `limit` random quotes (1–50) |
| `/quotes/quiz` | A random quote with four book titles to guess from |
| `/qotd` | Quote of the day |

Write endpoints (`POST /books`, `PUT`/`PATCH`/`DELETE /books/{id}`, and the same for `/stories`, `/characters` and `/quotes`) and the `/sandbox` endpoints are listed in the [API docs](/docs).

## Version 1

The original v1 API is kept for existing clients, separate from v2. It has its own routes (`routes/api_v1.php`), controllers (`App\Http\Controllers\V1`), models (`App\Models\V1`), tables (`v1_books`, `v1_quotes`, `v1_characters`, `v1_book_character`) and seeders (`database/seeders/V1`, a frozen copy of the v1 data). Changes to v2 don't affect it.

- **Paths:** the original `/api/books`, `/api/quotes`, … and the same under `/api/v1/...`. Its docs page is at `/v1`.
- **Responses:** plain JSON with no envelope, and v1's fields: books have `image` and a string `year_published`; quotes are `{ id, text, book: { id, title } }`. v1 lists individual stories as books (55 entries; 41 with an image appear in `/api/books`).
- **Bug fixes compared with the original v1:**
  - filtered results are arrays, not index-keyed objects;
  - `/books` filters must all match, and only `title`, `title_sort`, `year_published`, `description` and `image` filter;
  - `sort=-column` sorts descending;
  - `/quotes?text=` also finds matches at the start of a quote;
  - missing characters return 404 instead of an empty 200 or a 500;
  - `/quotes/random/{limit}` needs a number and returns at most 50.
- **Errors** use the same JSON body as v2: `{ "status": 404, "message": "Resource not found" }`.
- **Cache keys** start with `v1.`, so v1 and v2 never read each other's cached data.
- The sandbox and write endpoints are v2 only.

## Data

Seed data lives in `database/seeders`, one seeder per table.

- **Books** are published editions only (43), numbered by publication year. A collection such as *The Sneetches and Other Stories* is one book.
- **Stories** are the works inside the books (59). Most books contain one story; collections contain several.
- **Characters** (158) are numbered in order of their first appearance in a published book, and listed once even when they appear in several stories (e.g. Horton, the Whos, the Cat in the Hat). `CharacterStorySeeder` links them to stories; `BookCharacterSeeder` derives the book links from those.
- **Quotes** link to both the story they come from and that story's book.
- **Covers** for v2 live in `public/images/book-covers/v2/` (and `v2/large/`), named by the slug of the book title with apostrophes removed, e.g. `the-kings-stilts.jpg`. The numbered files in `book-covers/` are kept unchanged for v1.
