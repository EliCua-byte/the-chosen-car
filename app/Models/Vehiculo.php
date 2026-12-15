<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehiculo extends Model
{
    // PROPERTYS

    protected $table = 'vehiculos';

    protected $primaryKey = 'VehiculoID';

    public $timestamps = false;

    protected $attributes = [
        'Estado' => 'registrado',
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

    public function publicaciones(): HasMany
    {
        return $this->hasMany(Publicacion::class, 'VehiculoID');
    }

    public function modelo(): BelongsTo
    {
        return $this->belongsTo(Modelo::class, 'ModeloID', 'ModeloID');
    }

    public function imagenes(): HasMany
    {
        return $this->hasMany(Imagen::class, 'VehiculoID');
    }

    public function esEditable(): bool
    {
        return in_array(strtolower($this->Estado), ['registrado', 'rechazado'], true);
    }
}
