<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

abstract class Controller
{
    protected function pendiente(): Response
    {
        return response('Esta función está pendiente de implementar.', 501);
    }
}
