<?php

namespace App\Http\Middleware;

use App\Support\Sandbox;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

/**
 * Write routes only run inside a sandbox, so the main database is never changed.
 */
class RequireSandbox
{
    public function __construct(private readonly Sandbox $sandbox) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->sandbox->active()) {
            throw new HttpException(403, 'This request requires a sandbox token. Create one with POST /api/v2/sandbox and send it in the X-Sandbox-Token header.');
        }

        return $next($request);
    }
}
