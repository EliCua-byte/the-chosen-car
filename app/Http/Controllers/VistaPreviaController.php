<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class VistaPreviaController extends Controller
{
    public function catalogo(Request $request): View
    {
        $marcas = $this->marcas();
        $items = $this->publicaciones();
        $publicaciones = new LengthAwarePaginator($items, $items->count(), 12, 1, [
            'path' => $request->url(),
        ]);

        return view('catalogo.inderx', compact('publicaciones', 'marcas'));
    }

    public function detalle(int $publicacion): View
    {
        return view('catalogo.show', [
            'publicacion' => $this->publicacion($publicacion),
            'esFavorito' => false,
        ]);
    }

    public function vehiculos(): View
    {
        return view()->first(['vehiculos.index', 'vendedor.vehicuos.index'], ['vehiculos' => $this->autos()]);
    }

    public function misVehiculos(): View
    {
        return view('vendedor.vehicuos.index', ['vehiculos' => $this->autos()]);
    }

    public function crearVehiculo(): View
    {
        return view('vendedor.vehicuos.create', ['marcas' => $this->marcas()]);
    }

    public function crearPublicacion(int $vehiculo): View
    {
        return view('vendedor.publicaciones.create', ['vehiculo' => $this->vehiculo($vehiculo)]);
    }

    public function crearInspeccion(int $vehiculo): View
    {
        return view('mecanico.inspecciones.create', ['vehiculo' => $this->vehiculo($vehiculo)]);
    }

    public function editarReparacion(int $reparacion): View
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
            'inspeccion' => (object) ['vehiculo' => $this->vehiculo(12)],
        ];

        return view('mecanico.repraciones.edit', compact('reparacion'));
    }

    public function crearCompra(Request $request, int $publicacion): View
    {
        $comprador = $request->user() ?? (object) [
            'Nombre' => 'Ana',
            'Apellidos' => 'Torres',
            'Correo' => 'ana@example.com',
            'Telefono' => null,
        ];

        return view('compras.checkout', [
            'publicacion' => $this->publicacion($publicacion),
            'comprador' => $comprador,
        ]);
    }

    public function mostrarCompra(int $compra): View
    {
        abort_unless($compra === 1, 404);

        $publicacion = $this->publicacion(1);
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

    public function administrarCatalogos(): View
    {
        return view('admin.catalogos.index', [
            'marcas' => $this->marcas(),
            'pagosPendientes' => collect(),
            'usuariosDisponibles' => collect(),
            'mecanicos' => collect(),
        ]);
    }

    public function buscar(Request $request): View
    {
        $marcas = $this->marcas();
        $marca = $marcas->firstWhere('Nombre', $request->query('marcaSelecionada'));

        return view('buscar', [
            'automoviles' => $marcas->map(fn (object $marca) => (object) ['nombre' => $marca->Nombre]),
            'modelos' => collect($marca->modelos ?? [])->map(fn (object $modelo) => (object) ['MODELO' => $modelo->Nombre]),
        ]);
    }

    public function registro(Request $request): View|JsonResponse
    {
        $marcas = $this->marcas();

        if ($request->has('Marca')) {
            $marca = $marcas->firstWhere('MarcaID', $request->query('Marca'));
            $modelos = collect($marca->modelos ?? [])->map(fn (object $modelo) => [
                'ModeloID' => $modelo->ModeloID,
                'nombre' => $modelo->Nombre,
            ]);

            return response()->json($modelos);
        }

        return view('registrar', [
            'marcas' => $marcas->map(fn (object $marca) => (object) [
                'MarcaID' => $marca->MarcaID,
                'nombre' => $marca->Nombre,
            ]),
        ]);
    }

    public function pendiente(): Response
    {
        return response('Esta función está pendiente de implementar.', 501);
    }

    private function publicacion(int $id): object
    {
        $publicacion = $this->publicaciones()->firstWhere('PublicacionID', $id);
        abort_if($publicacion === null, 404);

        return $publicacion;
    }

    private function vehiculo(int $id): object
    {
        $vehiculo = $this->autos()->firstWhere('VehiculoID', $id);
        abort_if($vehiculo === null, 404);

        return $vehiculo;
    }

    private function marcas(): Collection
    {
        return collect([
            (object) [
                'MarcaID' => 1,
                'Nombre' => 'Toyota',
                'modelos' => [(object) ['ModeloID' => 1, 'Nombre' => 'Corolla']],
            ],
            (object) [
                'MarcaID' => 2,
                'Nombre' => 'Honda',
                'modelos' => [(object) ['ModeloID' => 2, 'Nombre' => 'Civic']],
            ],
        ]);
    }

    private function autos(): Collection
    {
        $marcas = $this->marcas();
        $ejemplos = [
            ['VehiculoID' => 10, 'MarcaID' => 1, 'Anio' => 2022, 'Kilometraje' => 34500, 'Precio' => 320000, 'Estado' => 'publicado', 'PublicacionID' => 1],
            ['VehiculoID' => 11, 'MarcaID' => 2, 'Anio' => 2021, 'Kilometraje' => 41000, 'Precio' => 385000, 'Estado' => 'publicado', 'PublicacionID' => 2],
            ['VehiculoID' => 12, 'MarcaID' => 1, 'Anio' => 2020, 'Kilometraje' => 56000, 'Precio' => 280000, 'Estado' => 'aprobado', 'PublicacionID' => null],
        ];

        $inspeccion = (object) [
            'Resultado' => 'aprobado',
            'KilometrajeInspeccion' => 34500,
            'Observaciones' => 'Motor, frenos y suspensión al 100%.',
            'certificado' => (object) [
                'Codigo' => 'CERT-2026-00010',
                'FechaVencimiento' => '2027-05-01',
                'DocumentoURL' => null,
            ],
            'mecanico' => (object) [
                'NumeroCertificacion' => 'ASE-88412',
                'usuario' => (object) ['Nombre' => 'Roberto', 'Apellidos' => 'Gómez'],
            ],
        ];

        return collect($ejemplos)->map(function (array $datos) use ($marcas, $inspeccion): object {
            $marca = $marcas->firstWhere('MarcaID', $datos['MarcaID']);
            $publicacionId = $datos['PublicacionID'];

            return (object) ($datos + [
                'VendedorID' => 99,
                'Transmision' => 'automatica',
                'Combustible' => 'gasolina',
                'Color' => 'Blanco',
                'VIN' => null,
                'Descripcion' => 'Vehículo de ejemplo para revisar las vistas.',
                'modelo' => (object) ['Nombre' => $marca->modelos[0]->Nombre, 'marca' => $marca],
                'imagenes' => collect(),
                'inspecciones' => $publicacionId === 1 ? collect([$inspeccion]) : collect(),
                'publicaciones' => $publicacionId ? collect([(object) ['PublicacionID' => $publicacionId]]) : collect(),
                'vendedor' => (object) ['Nombre' => 'Carlos', 'Apellidos' => 'Mendoza', 'FechaRegistro' => now()->subMonths(4)],
            ]);
        });
    }

    private function publicaciones(): Collection
    {
        return $this->autos()->whereNotNull('PublicacionID')->map(fn (object $vehiculo): object => (object) [
            'PublicacionID' => $vehiculo->PublicacionID,
            'VehiculoID' => $vehiculo->VehiculoID,
            'Titulo' => $vehiculo->modelo->marca->Nombre.' '.$vehiculo->modelo->Nombre.' '.$vehiculo->Anio,
            'Descripcion' => $vehiculo->Descripcion,
            'PrecioPublicado' => $vehiculo->Precio,
            'Estado' => 'activa',
            'vehiculo' => $vehiculo,
        ]);
    }
}
