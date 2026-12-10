<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class AuthController extends Controller
{
    public function login(): Response
    {
        return $this->pendiente();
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
