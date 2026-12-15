<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'usuarios';

    protected $primaryKey = 'UsuarioID';

    protected $authPasswordName = 'PasswordHash';

    protected $rememberTokenName = null;

    protected $hidden = ['PasswordHash'];

    public $timestamps = false;

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'RolID', 'RolID');
    }

    public function favoritos(): BelongsToMany
    {
        return $this->belongsToMany(Vehiculo::class, 'favoritos', 'UsuarioID', 'VehiculoID');
    }

    public function vehiculos(): HasMany
    {
        return $this->hasMany(Vehiculo::class, 'VendedorID');
    }

    public function tieneRolActivo(string $rol): bool
    {
        return $this->Estado === 'activo' && $this->rol?->Nombre === $rol;
    }
}
