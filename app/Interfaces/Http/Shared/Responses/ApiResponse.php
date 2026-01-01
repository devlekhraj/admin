<?php

declare(strict_types=1);

namespace App\Interfaces\Http\Shared\Responses;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    public static function ok(array $data = []): JsonResponse
    {
        return response()->json($data);
    }
}
