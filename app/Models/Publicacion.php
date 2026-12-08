<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Publicacion extends Model
{
    //modelo de publicacion
    protected $table = 'publicaciones';
    protected $primaryKey = 'PublicacionID';
    public $timestamps = false;
    protected $fillable = [
        'VehiculoID',
        'Titulo',
        'Descripcion',
        'PrecioPublicado',
        'Estado',
    ];

    public function vehiculo()
    {
        return $this->belongsTo( Vehiculo::class,'VehiculoID', 'VehiculoID');
    }
}
