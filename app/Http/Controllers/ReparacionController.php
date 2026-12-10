<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReparacionController extends Controller
{
    public function edit(int $reparacion): View
    {
        abort_unless($reparacion === 1, 404);

        $reparacion = (object) [
            'ReparacionID' => 1,
            'InspeccionID' => 1,
            'Descripcion' => 'Cambiar las pastillas de freno.',
            'Costo' => 1500,
            'Estado' => 'pendiente',
            'FechaInicio' => null,
            'FechaFin' => null,
            'inspeccion' => (object) ['vehiculo' => DatosVistaPrevia::vehiculo(12)],
        ];

        return view('mecanico.repraciones.edit', compact('reparacion'));
    }

    public function update(Request $request, int $reparacion): Response
    {
        return $this->pendiente();
    }
}
