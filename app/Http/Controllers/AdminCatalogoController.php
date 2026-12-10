<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AdminCatalogoController extends Controller
{
    public function index(): View
    {
        return view('admin.catalogos.index', [
            'marcas' => DatosVistaPrevia::marcas(),
            'pagosPendientes' => collect(),
            'usuariosDisponibles' => collect(),
            'mecanicos' => collect(),
        ]);
    }

    public function storeMarca(Request $request): Response
    {
        return $this->pendiente();
    }

    public function storeModelo(Request $request): Response
    {
        return $this->pendiente();
    }

    public function storeMecanico(Request $request): Response
    {
        return $this->pendiente();
    }
}
