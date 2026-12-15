<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Imagen extends Model
{
    protected $table = 'imagenes';

    protected $primaryKey = 'ImagenID';

    protected $fillable = ['URL', 'Tipo'];

    public $timestamps = false;
}
