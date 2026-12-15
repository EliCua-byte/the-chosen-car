<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class PublicacionController extends Controller
{
    public function create(Request $request, int $vehiculo): View
    {
        $vehiculo = $request->user()->vehiculos()
            ->with('modelo.marca')->where('Estado', 'aprobado')->findOrFail($vehiculo);
        $certificado = DB::table('inspecciones')
            ->leftJoin('certificados', 'certificados.InspeccionID', '=', 'inspecciones.InspeccionID')
            ->where('inspecciones.VehiculoID', $vehiculo->getKey())
            ->where('inspecciones.Resultado', 'aprobado')
            ->orderByDesc('inspecciones.Fecha')
            ->orderByDesc('inspecciones.InspeccionID')
            ->first(['certificados.Codigo']);

        return view('vendedor.publicaciones.create', compact('vehiculo', 'certificado'));
    }

    public function store(Request $request): Response
    {
        return $this->pendiente();
    }
}
