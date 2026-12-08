<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Marca extends Model
{
    // modelo de marcas, relacion foranea
    protected $table = 'marcas';
    protected $primaryKey = 'MarcaID';
    public $timestamps = false;

    protected $fillable = [
        'Nombre',
    ];

    public function modelo(){
        return $this->hasMany(Modelo::class,'MarcaID', 'MarcaID');
    }
}
