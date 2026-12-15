<?php

return [

    /*
    |--------------------------------------------------------------------------
    | API Sandbox
    |--------------------------------------------------------------------------
    |
    | Write requests (POST/PUT/PATCH/DELETE) run against a private SQLite copy
    | of the seeded data, identified by the X-Sandbox-Token header. The main
    | database is never written. See App\Support\Sandbox.
    |
    */

    'path' => env('SANDBOX_PATH', storage_path('app/sandbox')),

    'ttl_hours' => (int) env('SANDBOX_TTL_HOURS', 24),

    'max_sandboxes' => (int) env('SANDBOX_MAX', 500),

    'max_rows_per_table' => (int) env('SANDBOX_MAX_ROWS', 500),

];
