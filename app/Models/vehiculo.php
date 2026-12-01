<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use mysql_xdevapi\Table;

class Vehiculo extends Model
{
    // PROPERTYS

    protected $table = 'vehiculos';
    protected $primaryKey = 'VehiculoID';
    public $timestamps = false;
    protected $attributes = [
        "Estado" => "Pendiente"
    ];
    protected $fillable = [
        "Anio",
        "ModeloID",
        "VIN",
        "kilometraje",
        "color",
        "Transmision",
        "Combustible",
        "Precio",
        "Descripcion",
    ];




}

