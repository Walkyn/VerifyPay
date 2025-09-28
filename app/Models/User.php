<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'google_id',
        'nombre',
        'apellido',
        'email',
        'password',
        'role_id',
        'activo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
        ];
    }

    /**
     * Relaci贸n con el rol
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Relaci贸n con la cuenta de Google
     */
    public function googleAccount()
    {
        return $this->hasOne(GoogleAccount::class, 'google_id', 'google_id');
    }

    /**
     * Verificar si el usuario est谩 activo
     */
    public function isActivo(): bool
    {
        return $this->activo;
    }

    /**
     * Verificar si es super usuario
     */
    public function isSuperUsuario(): bool
    {
        return $this->role && $this->role->isSuperUsuario();
    }

    /**
     * Verificar si es administrador
     */
    public function isAdministrador(): bool
    {
        return $this->role && $this->role->isAdministrador();
    }

    /**
     * Verificar si es empleado
     */
    public function isEmpleado(): bool
    {
        return $this->role && $this->role->isEmpleado();
    }

    /**
     * Verificar si el creador Google tiene licencia activa
     */
    public function tieneCreadorConLicenciaActiva(): bool
    {
        // Si no tiene google_id, no puede tener creador Google
        if (!$this->google_id) {
            return false;
        }

        // Buscar la cuenta Google asociada
        $googleAccount = GoogleAccount::where('google_id', $this->google_id)->first();
        
        if (!$googleAccount) {
            return false;
        }

        // Verificar que la cuenta Google esté activa
        if ($googleAccount->estado !== 'activo') {
            return false;
        }

        // Verificar que tenga licencia activa
        return $googleAccount->tieneLicenciaActiva();
    }

    /**
     * Obtener nombre completo
     */
    public function getNombreCompletoAttribute(): string
    {
        return $this->nombre . ' ' . $this->apellidos;
    }

    /**
     * Scope para usuarios activos
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }
}
