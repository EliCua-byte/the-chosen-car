<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use App\Models\Publicacion;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CatalogoController extends Controller
{
    public function index(Request $request): View
    {
        $filtros = $request->validate([
            'q' => 'nullable|string|max:150',
            'marca_id' => 'nullable|integer|min:1',
            'transmision' => 'nullable|in:manual,automatica',
            'combustible' => 'nullable|in:gasolina,diesel,hibrido,electrico',
            'precio_max' => 'nullable|numeric|min:0',
        ]);

        $marcas = Marca::query()->orderBy('Nombre')->get();
        $consulta = Publicacion::query()
            ->with('vehiculo.modelo.marca')
            ->addSelect([
                'CodigoCertificado' => $this->inspeccionesAprobadas()
                    ->select('certificados.Codigo')
                    ->whereColumn('inspecciones.VehiculoID', 'publicaciones.VehiculoID')
                    ->limit(1),
            ])
            ->where('Estado', 'activa')
            ->orderByDesc('FechaPublicacion')
            ->orderByDesc('PublicacionID');

        if (isset($filtros['q'])) {
            $this->buscar($consulta, $filtros['q']);
        }

        if (isset($filtros['marca_id'])) {
            $consulta->whereRelation('vehiculo.modelo', 'MarcaID', '=', $filtros['marca_id']);
        }

        if (isset($filtros['transmision'])) {
            $consulta->whereRelation('vehiculo', 'Transmision', '=', $filtros['transmision']);
        }

        if (isset($filtros['combustible'])) {
            $consulta->whereRelation('vehiculo', 'Combustible', '=', $filtros['combustible']);
        }

        if (isset($filtros['precio_max'])) {
            $consulta->where('PrecioPublicado', '<=', $filtros['precio_max']);
        }

        $publicaciones = $consulta->paginate(12);
        $fotosPorVehiculo = $this->fotos()
            ->whereIn('VehiculoID', $publicaciones->pluck('VehiculoID'))
            ->get()
            ->groupBy('VehiculoID');

        return view('catalogo.inderx', compact('publicaciones', 'marcas', 'fotosPorVehiculo'));
    }

    public function show(int $publicacion): View
    {
        $publicacion = Publicacion::query()
            ->with('vehiculo.modelo.marca')
            ->whereIn('Estado', ['activa', 'vendida'])
            ->findOrFail($publicacion);

        $fotosVehiculo = $this->fotos()->where('VehiculoID', $publicacion->VehiculoID)->get();
        $vendedor = DB::table('usuarios')
            ->where('UsuarioID', $publicacion->vehiculo->VendedorID)
            ->first(['Nombre', 'Apellidos', 'FechaRegistro']);
        $ultimaInspeccion = $this->inspeccionesAprobadas()
            ->join('mecanicos', 'mecanicos.MecanicoID', '=', 'inspecciones.MecanicoID')
            ->join('usuarios', 'usuarios.UsuarioID', '=', 'mecanicos.UsuarioID')
            ->where('inspecciones.VehiculoID', $publicacion->VehiculoID)
            ->first([
                'inspecciones.Observaciones',
                'inspecciones.KilometrajeInspeccion',
                'certificados.Codigo',
                'certificados.FechaVencimiento',
                'certificados.DocumentoURL',
                'mecanicos.NumeroCertificacion',
                'usuarios.Nombre',
                'usuarios.Apellidos',
            ]);
        $esFavorito = false;

        return view('catalogo.show', compact('publicacion', 'fotosVehiculo', 'vendedor', 'ultimaInspeccion', 'esFavorito'));
    }

    private function buscar(Builder $consulta, string $texto): void
    {
        $patron = '%'.$texto.'%';

        $consulta->where(function (Builder $consulta) use ($texto, $patron): void {
            $consulta->whereLike('Titulo', $patron)
                ->orWhereHas('vehiculo.modelo', fn (Builder $modelo) => $modelo->whereLike('Nombre', $patron))
                ->orWhereHas('vehiculo.modelo.marca', fn (Builder $marca) => $marca->whereLike('Nombre', $patron));

            if (preg_match('/^\d{4}$/', $texto)) {
                $consulta->orWhereRelation('vehiculo', 'Anio', '=', (int) $texto);
            }
        });
    }

    private function fotos(): QueryBuilder
    {
        return DB::table('imagenes')->where('Tipo', 'vehiculo')->orderBy('ImagenID');
    }

    private function inspeccionesAprobadas(): QueryBuilder
    {
        return DB::table('inspecciones')
            ->leftJoin('certificados', 'certificados.InspeccionID', '=', 'inspecciones.InspeccionID')
            ->where('inspecciones.Resultado', 'aprobado')
            ->orderByDesc('inspecciones.Fecha')
            ->orderByDesc('inspecciones.InspeccionID');
    }
}
