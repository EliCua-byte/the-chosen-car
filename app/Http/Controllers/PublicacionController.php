<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PublicacionController extends Controller
{
    public function create(int $vehiculo): View
    {
        return view('vendedor.publicaciones.create', ['vehiculo' => DatosVistaPrevia::vehiculo($vehiculo)]);
    }

    public function store(Request $request): Response
    {
        return $this->pendiente();
    }
}
