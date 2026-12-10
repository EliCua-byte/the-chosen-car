<?php

namespace App\Http\Controllers;
use App\Models\Vehiculo;
use App\Models\Marca;
use App\Models\Publicacion;
use function Laravel\Prompts\select;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class CatalogoController extends Controller
{
    //recupreamos informacion para los Vehiculos con publicacion
    public function index(Request $request) {
        $Marca =  Marca::query()->get();
        $publicacionesGenerales = Publicacion::query()->get();
        //$vehiculos = Vehiculo::query()->get();
        //filtros aplicados
        $publicaciones = $this->validadorPublicacion($request, $publicacionesGenerales);

        return view('catalogo.inderx', compact('Marca', 'publicaciones'));

    }
    private function validadorPublicacion(Request $request, $publicaciones) {
        $datosValidados = $request->validate([
           'marca' => 'string|max:100',
            'Transmision' => 'string|max:100|in:manual,automatica',
            'combustible' => 'string|max:100|in:gasolina,diesel,hibrido,electrico',
            'Precio' => 'numeric|min:100,000',

        ]);

        return $this->consulta($datosValidados, $publicaciones);

    }
    private function consulta($datosValidados, $publicaciones) {

        $Marca = $datosValidados['marca'] ?? null;
        $Transmision = $datosValidados['Transmision'] ?? null;
        $Combustible = $datosValidados['combustible'] ?? null;
        $PrecioMax = $datosValidados['Precio'] ?? null;


        return $publicaciones->when($Marca !== null, function ($query) use ($Marca) {
            $query->whereHas('vehiculo'.'modelo'.'marca', function ($query) use ($Marca) {
                $query->where('marca', '=', $Marca);
            });
        });
    }
}
