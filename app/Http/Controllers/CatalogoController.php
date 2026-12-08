<?php

namespace App\Http\Controllers;
use function Laravel\Prompts\select;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class CatalogoController extends Controller
{
    //recupreamos informacion
    public function index() {
        $vehiculos = DB::table('vehiculos')->select('*')->get();
        return view('catalogo.inderx', compact('vehiculos'));

    }
}
