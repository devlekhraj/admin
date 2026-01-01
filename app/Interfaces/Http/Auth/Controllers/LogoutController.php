<?php

declare(strict_types=1);

namespace App\Interfaces\Http\Auth\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LogoutController
{
    public function logout(Request $request): RedirectResponse
    {
        return redirect('/login');
    }
}
