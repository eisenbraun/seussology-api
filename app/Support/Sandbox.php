<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\Uid\Ulid;

/**
 * Per-client API sandbox for the simulated CRUD API.
 *
 * Each sandbox is a private SQLite copy of the seeded data, named after a ULID
 * token. The token's ULID timestamp is its creation time, so expiry needs no
 * extra storage. While a sandbox is active, it is the default DB connection;
 * the main database is never written.
 */
class Sandbox
{
    public const HEADER = 'X-Sandbox-Token';

    public const CONNECTION = 'sandbox';

    private const TEMPLATE_CONNECTION = 'sandbox_template';

    private ?string $token = null;

    private ?string $previousConnection = null;

    /**
     * Create a new sandbox from the template.
     *
     * @return array{token: string, expires_at: string}
     */
    public function create(): array
    {
        $this->ensureTemplate();
        $this->prune();

        if ($this->count() >= config('sandbox.max_sandboxes')) {
            throw new HttpException(503, 'The sandbox is at capacity. Please try again later.');
        }

        $token = (string) new Ulid;

        if (! copy($this->templatePath(), $this->pathFor($token))) {
            throw new RuntimeException('Could not create the sandbox database.');
        }

        return $this->describe($token);
    }

    /**
     * Make the sandbox for this token the default database connection.
     */
    public function activate(string $token): void
    {
        $token = strtoupper(trim($token));

        if (! $this->exists($token)) {
            throw new HttpException(401, 'Invalid or expired sandbox token. Create a new one with POST /api/v2/sandbox.');
        }

        config(['database.connections.'.self::CONNECTION.'.database' => $this->pathFor($token)]);
        DB::purge(self::CONNECTION);

        $this->previousConnection = DB::getDefaultConnection();
        DB::setDefaultConnection(self::CONNECTION);
        $this->token = $token;
    }

    /**
     * Restore the main database connection.
     */
    public function deactivate(): void
    {
        if ($this->previousConnection !== null) {
            DB::setDefaultConnection($this->previousConnection);
        }

        DB::purge(self::CONNECTION);
        $this->previousConnection = null;
        $this->token = null;
    }

    public function active(): bool
    {
        return $this->token !== null;
    }

    public function token(): ?string
    {
        return $this->token;
    }

    /**
     * @return array{token: string, expires_at: string}
     */
    public function describe(string $token): array
    {
        return [
            'token' => $token,
            'expires_at' => $this->expiresAt($token)->toIso8601String(),
        ];
    }

    public function exists(string $token): bool
    {
        return Ulid::isValid($token)
            && is_file($this->pathFor($token))
            && $this->expiresAt($token)->isFuture();
    }

    public function expiresAt(string $token): CarbonImmutable
    {
        return CarbonImmutable::instance(Ulid::fromString($token)->getDateTime())
            ->addHours(config('sandbox.ttl_hours'));
    }

    /**
     * Delete the active sandbox.
     */
    public function destroy(): void
    {
        $token = $this->token ?? throw new RuntimeException('No sandbox is active.');

        $this->deactivate();
        @unlink($this->pathFor($token));
    }

    /**
     * Delete expired sandboxes and stray files. Returns how many were removed.
     */
    public function prune(): int
    {
        $removed = 0;

        foreach (glob($this->directory().'/*.sqlite') ?: [] as $file) {
            $name = basename($file, '.sqlite');

            if ($name === 'template') {
                continue;
            }

            if (! Ulid::isValid($name) || $this->expiresAt($name)->isPast()) {
                @unlink($file);
                $removed++;
            }
        }

        return $removed;
    }

    public function count(): int
    {
        return count(glob($this->directory().'/*.sqlite') ?: []) - (is_file($this->templatePath()) ? 1 : 0);
    }

    /**
     * Reject a create request when the sandbox already holds the maximum rows for this model.
     *
     * @param  class-string<Model>  $model
     */
    public function ensureCapacity(string $model): void
    {
        $max = config('sandbox.max_rows_per_table');

        if ($model::query()->count() >= $max) {
            $table = (new $model)->getTable();

            throw new HttpException(403, "Sandbox limit reached: a sandbox can hold at most {$max} {$table}.");
        }
    }

    /**
     * Build the seeded template database that new sandboxes are copied from.
     */
    public function ensureTemplate(bool $rebuild = false): void
    {
        if (! $rebuild && is_file($this->templatePath())) {
            return;
        }

        Cache::lock('sandbox-template', 120)->block(60, function () use ($rebuild) {
            if (! $rebuild && is_file($this->templatePath())) {
                return;
            }

            $building = $this->directory().'/template.building.sqlite';
            @unlink($building);
            touch($building);

            config(['database.connections.'.self::TEMPLATE_CONNECTION => [
                'driver' => 'sqlite',
                'database' => $building,
                'prefix' => '',
                'foreign_key_constraints' => true,
            ]]);
            DB::purge(self::TEMPLATE_CONNECTION);

            // migrate:fresh drops every table on the connection: make certain it is the new file.
            if (DB::connection(self::TEMPLATE_CONNECTION)->getDatabaseName() !== $building) {
                throw new RuntimeException('Refusing to build the sandbox template on an unexpected database.');
            }

            Artisan::call('migrate:fresh', [
                '--database' => self::TEMPLATE_CONNECTION,
                '--seed' => true,
                '--force' => true,
            ]);

            DB::purge(self::TEMPLATE_CONNECTION);

            if (! rename($building, $this->templatePath())) {
                throw new RuntimeException('Could not save the sandbox template.');
            }
        });
    }

    public function templatePath(): string
    {
        return $this->directory().'/template.sqlite';
    }

    private function pathFor(string $token): string
    {
        return $this->directory().'/'.$token.'.sqlite';
    }

    private function directory(): string
    {
        $dir = config('sandbox.path');

        if (! is_dir($dir) && ! mkdir($dir, 0755, true) && ! is_dir($dir)) {
            throw new RuntimeException("Could not create the sandbox directory [{$dir}].");
        }

        return $dir;
    }
}
