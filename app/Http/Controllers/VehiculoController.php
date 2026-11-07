<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use function Laravel\Prompts\select;

class VehiculoController extends Controller
{
    //
    public function validacion(Request $request) {
        return $request->validate([
            'marca' => 'required|max:30|string',
            'modelo' => 'required|max:50|string',
            'anio' => 'required|integer|min:1990|max:2026',
            'precio' => 'required|numeric|gt:100000',
        ], [
            'marca.required' => 'El campo marca es obligatorio',
            'modelo.required' => 'El campo modelo es obligatorio',
            'anio.required' => 'El campo anio es obligatorio',
            'precio.required' => 'El campo precio es obligatorio',
            'marca.max' => 'La marca no puede superar los 30 caracteres.',
            'anio.min' => 'El año debe ser igual o posterior a 1990.',
            'precio.gt' => 'El precio debe ser mayor que $10,000.'
        ]);
    }
    public function mostrarVista() {
        return view('registrar');
    }
    // FILTRA MEDIANTE LAS QUERYS DEL USUARIO EL AUTO SOLICITADO
    public function buscarQuery(request $request) {
        $marcaQ = $request->query('marcaSelecionada', null);
        $coincidence = DB::table('marcas')->select('nombre')->get();

        $resultado = DB::table('marcas')->where('nombre', '=', $marcaQ)->get();



        return view('buscar', ['automoviles' => $coincidence, 'resultados' => $resultado]);



    }
}
