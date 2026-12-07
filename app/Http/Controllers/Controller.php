<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

abstract class Controller
{
    /**
     * Format standar JSON response API BARDIR.
     */
    protected function apiResponse(bool $success, string $message, mixed $data = null, int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => $success,
            'message' => $message,
            'data' => $data,
            'timestamp' => now()->format('Y-m-d H:i:s'),
        ], $status);
    }
}
