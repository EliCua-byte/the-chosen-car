<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
        $automovilesRegistrados = [
            'auto1' => ['marca' => 'toyota', 'anio' => 1998, 'precio' => 1300000],
            'auto2' => ['marca' => 'audi', 'anio' => 2020, 'precio' => 185000],
            'auto3' => ['marca' => 'volkswagen', 'anio' => 2026, 'precio' => 320000],
            'auto4' => ['marca' => 'volvo', 'anio' => 1990, 'precio' => 500000],
            'auto5' => ['marca' => 'audi', 'anio' => 2026, 'precio' => 500000],
            'auto6' => ['marca' => 'volvo', 'anio' => 2026, 'precio' => 500000],
            'auto7' => ['marca' => 'audi', 'anio' => 2026, 'precio' => 500000],
        ];

        $marca = $request->query('marca', null);
        $anio = $request->query('anio', null);
        $precio = $request->query('precio', null);

        $coincidence = [];

        foreach ($automovilesRegistrados as $vehiculo) {
            if ( $vehiculo['marca'] == $marca || empty($marca)) {
                if (($vehiculo['anio'] == $anio || empty($anio)) && ($precio >= $vehiculo['precio'] || empty($precio))) {
                    $coincidence[] = $vehiculo;
                }
            }
        }

        if (empty($coincidence)) {
            return "No hay automoviles registrados";
        }


        return view('buscar', ['automoviles' => $coincidence]);
    }
}
