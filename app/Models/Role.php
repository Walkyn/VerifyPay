<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    // Nombres de roles disponibles
    const SUPER_USUARIO = 'super-usuario';
    const ADMINISTRADOR = 'administrador';
    const EMPLEADO = 'empleado';

    /**
     * Relación con usuarios
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Verificar si es super usuario
     */
    public function isSuperUsuario(): bool
    {
        return $this->nombre === self::SUPER_USUARIO;
    }

    /**
     * Verificar si es administrador
     */
    public function isAdministrador(): bool
    {
        return $this->nombre === self::ADMINISTRADOR;
    }

    /**
     * Verificar si es empleado
     */
    public function isEmpleado(): bool
    {
        return $this->nombre === self::EMPLEADO;
    }

    /**
     * Obtener roles activos
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }
}