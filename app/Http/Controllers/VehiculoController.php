<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use function Laravel\Prompts\select;

class VehiculoController extends Controller
{
    //
    public function validacion(Request $request) {
        $vehiculoValidado = $request->validate([
            'Modelo' => 'required|max:50|string',
            'anio' => 'required|integer|min:1990|max:2026',
            'precio' => 'required|numeric|gt:100000',
            'VIN' => 'required|string|min:11|max:17',
            'Kilometraje'=> 'required|integer|min:10000|max:999999',
            'color' => 'required|string',
            'Transmision' => 'required|string',
            'Combustible' => 'required|string',
            'Descripcion' => 'required|string|min:1|max:1000',

        ], [
            'modelo.required' => 'El campo modelo es obligatorio',
            'anio.required' => 'El campo anio es obligatorio',
            'precio.required' => 'El campo precio es obligatorio',
            'marca.max' => 'La marca no puede superar los 30 caracteres.',
            'anio.min' => 'El año debe ser igual o posterior a 1990.',
            'precio.gt' => 'El precio debe ser mayor que $10,000.'
        ]);

        //dd($vehiculoValidado);

        return $this->vehiculoValido($vehiculoValidado);
    }
    private function vehiculoValido(array $vehiculo) {
        DB::table('vehiculos')->insert([
            'VendedorID' => 1,
            'ModeloID' => $vehiculo['Modelo'],
            'anio' => $vehiculo['anio'],
            'VIN' => $vehiculo['VIN'],
            'Kilometraje' => $vehiculo['Kilometraje'],
            'Color' => $vehiculo['color'],
            'Transmision' => $vehiculo['Transmision'],
            'Combustible' => $vehiculo['Combustible'],
            'Precio' => $vehiculo['precio'],
            'Descripcion' => $vehiculo['Descripcion'],
            ]);
    }

    // FILTRA MEDIANTE LAS QUERYS DEL USUARIO EL AUTO SOLICITADO
    public function buscarQuery(request $request) {
        $marcaQ = $request->query('marcaSelecionada', null);
        $coincidence = DB::table('marcas')->select('nombre')->get();

        if ($marcaQ != null) {
            $modelos = DB::table('marcas')
                ->join('modelos', 'marcas.MarcaID', '=', 'modelos.MarcaID')
                ->select( 'modelos.nombre AS MODELO')
                ->where('marcas.nombre', '=', $marcaQ )
                ->get();
            return view('buscar', [
                'automoviles' => $coincidence,
                'modelos' => $modelos
            ]);
        } else {
            return view('buscar', ['automoviles' => $coincidence]);
        }

    }
    public function buscarParaRegistro(Request $request) {
        // el usuario seleciona una opcion y es escuchada por le navegador
        $marca = $request->query('Marca', null);
        // busca todas las marcas y las muestra en el navegador
        $buscamos = DB::table("marcas")->select('nombre', 'MarcaID')->get();
        // cuando el usuario selecciona una opcion deja de ser null y ejecuta el codigo
        if ($marca != null) {
            // consulta en base al id de la marca que el usuario selecciono
            $modelos = DB::table('modelos')
                ->Join('marcas', 'modelos.MarcaID', '=', 'marcas.MarcaID')
                ->select('modelos.nombre', 'modelos.ModeloID')
                ->where('modelos.MarcaID','=',$marca)
                ->get();
            // envia una respuesta json al navegador
            return response()->json($modelos);
        } else{
            // mientras el usuario no seleccione nada el

            return view('registrar', [
                "marcas" => $buscamos
            ]);
        }



    }
}
