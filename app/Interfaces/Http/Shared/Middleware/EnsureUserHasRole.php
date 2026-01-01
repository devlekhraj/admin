<?php

declare(strict_types=1);

namespace App\Interfaces\Http\Shared\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        return $next($request);
    }
}
