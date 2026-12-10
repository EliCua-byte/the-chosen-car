<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class FavoritoController extends Controller
{
    public function index(): Response
    {
        return $this->pendiente();
    }

    public function toggle(int $vehiculo): Response
    {
        return $this->pendiente();
    }
}
