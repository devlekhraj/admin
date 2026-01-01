<?php

declare(strict_types=1);

namespace App\Interfaces\Http\Teacher\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TeacherController
{
    public function store(Request $request): JsonResponse
    {
        return response()->json(['status' => 'ok']);
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(['id' => $id]);
    }
}
