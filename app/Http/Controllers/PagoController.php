<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PagoController extends Controller
{
    public function store(Request $request, int $compra): Response
    {
        return $this->pendiente();
    }

    public function aprobar(int $pago): Response
    {
        return $this->pendiente();
    }
}
