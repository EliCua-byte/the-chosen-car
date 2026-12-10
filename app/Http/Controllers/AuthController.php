<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

class AuthController extends Controller
{
    public function login(): View
    {
        return view('login');
    }

    public function register(): Response
    {
        return $this->pendiente();
    }

    public function logout(): Response
    {
        return $this->pendiente();
    }
}
