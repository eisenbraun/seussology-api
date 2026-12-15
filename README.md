# Seussology API

The Seussology API is a RESTful web service to obtain information about books written by Theodore Geisel, better known as Dr. Seuss.

Version 2.0 runs on Laravel 13 and serves every endpoint under `/api/v2`.

## Setup

Requires PHP 8.3+ (with `pdo_sqlite` for the sandbox), Composer and MySQL.

```sh
composer install
cp .env.example .env        # set DB_* for your MySQL database
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Run the tests (SQLite in memory, no MySQL needed):

```sh
php artisan test
```

### Caching

API reads are cached by `App\Support\ApiCache`. Caching is **skipped when `APP_ENV=local`**, so data changes show up immediately during development. In other environments, results are cached forever (the quote of the day until midnight). After changing data or deploying, run:

```sh
php artisan cache:clear
```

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

- Run `php artisan migrate --force` (or `migrate:fresh --seed`), `php artisan sandbox:template` and `php artisan cache:clear` on each deploy.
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
| `/stories/{id}/quotes` | Quotes from a story |
| `/characters` | All characters |
| `/characters/{id}` | A single character |
| `/characters/{id}/books` | Books a character appears in |
| `/quotes` | All quotes, with their book and story. Filter with `text` |
| `/quotes/{id}` | A single quote |
| `/quotes/random/{limit}` | `limit` random quotes (1–50) |
| `/quotes/quiz` | A random quote with four book titles to guess from |
| `/qotd` | Quote of the day |

Write endpoints (`POST /books`, `PUT`/`PATCH`/`DELETE /books/{id}`, and the same for `/stories`, `/characters` and `/quotes`) need a sandbox token; see [Sandbox](#sandbox-simulated-writes).

## Data

Seed data lives in `database/seeders`, one seeder per table.

- **Books** are published editions only (42), numbered by publication year. A collection such as *The Sneetches and Other Stories* is one book.
- **Stories** are the works inside the books (55). Most books contain one story; collections contain several.
- **Quotes** link to both the story they come from and that story's book.
- **Covers** for v2 live in `public/images/book-covers/v2/` (and `v2/large/`), named by the slug of the book title with apostrophes removed, e.g. `the-kings-stilts.jpg`. The numbered files in `book-covers/` are kept unchanged for v1.
