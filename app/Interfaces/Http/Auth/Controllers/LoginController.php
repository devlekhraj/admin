<?php

declare(strict_types=1);

namespace App\Interfaces\Http\Auth\Controllers;

use App\Interfaces\Http\Auth\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LoginController
{
    public function show(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        return redirect('/dashboard');
    }
}
