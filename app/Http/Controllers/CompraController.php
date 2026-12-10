<?php

namespace App\Http\Controllers;

use App\Models\Publicacion;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class CompraController extends Controller
{
    public function index(): RedirectResponse
    {
        return to_route('compras.show', ['compra' => 1]);
    }

    public function create(Request $request, int $publicacion): View
    {
        $publicacion = Publicacion::query()
            ->with('vehiculo.modelo.marca')
            ->where('Estado', 'activa')
            ->findOrFail($publicacion);

        $foto = DB::table('imagenes')
            ->where('Tipo', 'vehiculo')
            ->where('VehiculoID', $publicacion->VehiculoID)
            ->orderBy('ImagenID')
            ->first();

        return view('compras.checkout', [
            'publicacion' => $publicacion,
            'comprador' => $request->user(),
            'foto' => $foto,
            'volverUrl' => route('catalogo.show', $publicacion->PublicacionID),
        ]);
    }

    public function vistaPrevia(Request $request, int $publicacion): View
    {
        $comprador = $request->user() ?? (object) [
            'Nombre' => 'Ana',
            'Apellidos' => 'Torres',
            'Correo' => 'ana@example.com',
            'Telefono' => null,
        ];

        return view('compras.checkout', [
            'publicacion' => DatosVistaPrevia::publicacion($publicacion),
            'comprador' => $comprador,
            'foto' => null,
            'volverUrl' => route('catalogo.index'),
        ]);
    }

    public function show(int $compra): View
    {
        abort_unless($compra === 1, 404);

        $publicacion = DatosVistaPrevia::publicacion(1);
        $compra = (object) [
            'CompraID' => 1,
            'FechaCompra' => now(),
            'PrecioFinal' => $publicacion->PrecioPublicado,
            'Estado' => 'pendiente',
            'publicacion' => $publicacion,
            'pagos' => collect(),
        ];

        return view('compras.show', compact('compra'));
    }

    public function store(Request $request): Response
    {
        return $this->pendiente();
    }
}
