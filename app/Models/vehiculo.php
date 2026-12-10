<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Vehiculo extends Model
{
    // PROPERTYS

    protected $table = 'vehiculos';
    protected $primaryKey = 'VehiculoID';
    public $timestamps = false;
    protected $attributes = [
        "Estado" => "Registrado"
    ];
    protected $fillable = [
        'VendedorID',
        'Anio',
        'ModeloID',
        'VIN',
        'Kilometraje',
        'Color',
        'Transmision',
        'Combustible',
        'Precio',
        'Descripcion',
    ];

    public function publicaciones()
    {
        return $this->hasMany(Publicacion::class, 'VehiculoID');
    }

    public function modelos(){
        return $this->belongsTo(Modelo::class, 'VehiculoID', "ModeloID");
    }


}

