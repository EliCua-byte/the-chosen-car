<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modelo extends Model
{
    // Modelo de vehiculos
    protected $table = 'modelos';
    protected $primaryKey = 'ModeloID';
    public $timestamps = false;
    protected $fillable = [
        'Nombre',
    ];
 public function marca()
 {
     return $this->belongsTo(Marca::class, 'MarcaID', 'MarcaID');

 }
}
