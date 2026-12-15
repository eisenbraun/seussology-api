<?php

namespace App\Http\Middleware;

use App\Support\Sandbox;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * When a request carries an X-Sandbox-Token header, run it against that sandbox's
 * private database, then restore the main connection.
 */
class UseSandbox
{
    public function __construct(private readonly Sandbox $sandbox) {}

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header(Sandbox::HEADER);

        if ($token === null || trim($token) === '') {
            return $next($request);
        }

        $this->sandbox->activate($token);

        try {
            return $next($request);
        } finally {
            $this->sandbox->deactivate();
        }
    }
}
