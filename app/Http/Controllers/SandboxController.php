<?php

namespace App\Http\Controllers;

use App\Support\Sandbox;
use Illuminate\Http\JsonResponse;

class SandboxController extends Controller
{
    public function __construct(private readonly Sandbox $sandbox) {}

    public function store(): JsonResponse
    {
        return $this->respond($this->sandbox->create(), 201);
    }

    public function show(): JsonResponse
    {
        return $this->respond($this->sandbox->describe($this->sandbox->token()));
    }

    public function destroy(): JsonResponse
    {
        $token = $this->sandbox->token();
        $this->sandbox->destroy();

        return $this->respond(['token' => $token, 'deleted' => true]);
    }
}
