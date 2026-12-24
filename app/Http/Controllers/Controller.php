<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

abstract class Controller
{
    /**
     * Wrap a successful payload in the standard API envelope: { "status": 200, "data": ... }.
     */
    protected function respond(mixed $data, int $status = 200): JsonResponse
    {
        return response()->json([
            'status' => $status,
            'data' => $data,
        ], $status);
    }

    /**
     * Standard response for a successful DELETE.
     */
    protected function deleted(int $id): JsonResponse
    {
        return $this->respond(['id' => $id, 'deleted' => true]);
    }
}
