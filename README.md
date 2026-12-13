# Seussology API

The Seussology API is a RESTful web service to obtain information about books written by Theodore Geisel, better known as Dr. Seuss.

Version 2.0 runs on Laravel 13 and serves every endpoint under `/api/v2`.

## Setup

Requires PHP 8.3+, Composer and MySQL.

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

All are `GET` and prefixed with `/api/v2`.

| Path | Description |
| --- | --- |
| `/books` | Books with a cover. Filter by `title`, `title_sort`, `year_published`, `description` (case-insensitive, all must match). Sort with `sort=title`, `sort=-year_published`, etc. (`id`, `title`, `title_sort`, `year_published`) |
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

## Data

Seed data lives in `database/seeders`, one seeder per table.

- **Books** are published editions only (42), numbered by publication year. A collection such as *The Sneetches and Other Stories* is one book.
- **Stories** are the works inside the books (55). Most books contain one story; collections contain several.
- **Quotes** link to both the story they come from and that story's book.
- **Covers** for v2 live in `public/images/book-covers/v2/` (and `v2/large/`), named by the slug of the book title with apostrophes removed, e.g. `the-kings-stilts.jpg`. The numbered files in `book-covers/` are kept unchanged for v1.
