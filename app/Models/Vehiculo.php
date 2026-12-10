<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vehiculo extends Model
{
    // PROPERTYS

    protected $table = 'vehiculos';

    protected $primaryKey = 'VehiculoID';

    public $timestamps = false;

    protected $attributes = [
        'Estado' => 'Registrado',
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

    public function modelo(): BelongsTo
    {
        return $this->belongsTo(Modelo::class, 'ModeloID', 'ModeloID');
    }
}
