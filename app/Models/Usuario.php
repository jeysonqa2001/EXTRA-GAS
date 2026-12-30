<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;

class Usuario extends Authenticatable
{
    protected $table = 'usuarios';

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = null;

    protected $fillable = ['codigo', 'nombre', 'usuario', 'email', 'password_hash', 'activo'];

    protected $hidden = ['password_hash'];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Rol::class, 'usuario_roles', 'usuario_id', 'rol_id');
    }

    public function tieneRol(string $nombreRol): bool
    {
        return $this->roles()->where('nombre', $nombreRol)->exists();
    }

    public static function siguienteCodigo(bool $bloquear = false): string
    {
        $consulta = static::query();

        if ($bloquear) {
            $consulta->lockForUpdate();
        }

        $ultimo = (int) $consulta->max(DB::raw('CAST(codigo AS UNSIGNED)'));

        return (string) (max($ultimo, 800000) + 1);
    }
}