<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class InspeccionController extends Controller
{
    public function index(): View
    {
        return view('mecanico.inspecciones.index');
    }

    public function create(int $vehiculo): View
    {
        return view('mecanico.inspecciones.create', ['vehiculo' => DatosVistaPrevia::vehiculo($vehiculo)]);
    }

    public function store(Request $request): Response
    {
        return $this->pendiente();
    }
}
