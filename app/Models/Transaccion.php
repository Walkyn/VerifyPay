<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaccion extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'transacciones';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nombre_transferidor',
        'descripcion',
        'monto',
        'codigo_seguridad',
        'fecha_transaccion',
        'hora_transaccion',
        'google_account_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'monto' => 'decimal:2',
        'fecha_transaccion' => 'datetime',
        'hora_transaccion' => 'datetime',
    ];

    /**
     * Relación con el usuario
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(GoogleAccount::class);
    }

    /**
     * Scope para filtrar por usuario
     */
    public function scopePorUsuario($query, $googleAccountId)
    {
        return $query->where('google_account_id', $googleAccountId);
    }

    /**
     * Scope para filtrar por rango de fechas
     */
    public function scopePorRangoFechas($query, $fechaInicio, $fechaFin)
    {
        return $query->whereBetween('fecha_transaccion', [$fechaInicio, $fechaFin]);
    }

    /**
     * Scope para filtrar por código de seguridad
     */
    public function scopePorCodigoSeguridad($query, $codigo)
    {
        return $query->where('codigo_seguridad', $codigo);
    }

    /**
     * Scope para filtrar por monto mínimo
     */
    public function scopeMontoMinimo($query, $monto)
    {
        return $query->where('monto', '>=', $monto);
    }

    /**
     * Scope para filtrar por monto máximo
     */
    public function scopeMontoMaximo($query, $monto)
    {
        return $query->where('monto', '<=', $monto);
    }

    /**
     * Obtener el monto formateado
     */
    public function getMontoFormateadoAttribute(): string
    {
        return '$' . number_format($this->monto, 2, ',', '.');
    }

    /**
     * Verificar si la transacción es reciente (últimas 24 horas)
     */
    public function isReciente(): bool
    {
        return $this->fecha_transaccion->diffInHours(now()) <= 24;
    }

    /**
     * Obtener la fecha formateada
     */
    public function getFechaFormateadaAttribute(): string
    {
        return $this->fecha_transaccion->format('d/m/Y');
    }

    /**
     * Obtener la hora formateada
     */
    public function getHoraFormateadaAttribute(): string
    {
        return $this->hora_transaccion->format('H:i:s');
    }
}