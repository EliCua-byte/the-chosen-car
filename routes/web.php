<?php
use App\Http\Controllers\VehiculoController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
//use Illuminate\Http\Request;
// RUTA INICIAL
Route::get('/', function () {
    return view('inicio');
});

// VEHICULOS EN VENTA
Route::get('/vehiculos');

// REGISTRO METODOS GET Y POST
Route::post('/registro', [VehiculoController::class, 'validacion']);
Route::get('/registro', [VehiculoController::class, 'buscarParaRegistro']);

// VERIFICADOS Y POR VERIFICAR
Route::get('/verificados', function() {
   return view('verificados');
});
// MOTOR DE BUSQUEDA, LLAMA AL METODO buscarQuery de la clase Vehiculocontroller
Route::get('/buscar', [VehiculoController::class, 'buscarQuery']);
