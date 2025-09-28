<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoogleAccount extends Model
{
    protected $fillable = [
        'google_id',
        'email',
        'nombre',
        'apellido',
        'avatar_url',
        'estado',
        'dias_licencia',
        'fecha_inicio_licencia',
        'fecha_fin_licencia',
        'ultimo_acceso',
    ];

    protected $casts = [
        'ultimo_acceso' => 'datetime',
        'fecha_inicio_licencia' => 'datetime',
        'fecha_fin_licencia' => 'datetime',
    ];

    // Estados disponibles
    const ESTADO_VERIFICADO = 'verificado';
    const ESTADO_PENDIENTE = 'pendiente';
    const ESTADO_RECHAZADO = 'rechazado';

    // Métodos para manejar licencias
    public function tieneLicenciaActiva()
    {
        if ($this->dias_licencia <= 0) {
            return false;
        }

        if (!$this->fecha_inicio_licencia) {
            return false;
        }

        // Usar fecha_fin_licencia si está disponible, sino calcularla sin modificar la fecha original
        if ($this->fecha_fin_licencia) {
            $fechaFin = $this->fecha_fin_licencia;
        } else {
            $fechaFin = $this->fecha_inicio_licencia->copy()->addDays($this->dias_licencia);
        }
        
        return now()->lte($fechaFin);
    }

    public function diasRestantesLicencia()
    {
        if (!$this->tieneLicenciaActiva()) {
            return 0;
        }

        // Usar fecha_fin_licencia si está disponible, sino calcularla sin modificar la fecha original
        if ($this->fecha_fin_licencia) {
            $fechaFin = $this->fecha_fin_licencia;
        } else {
            $fechaFin = $this->fecha_inicio_licencia->copy()->addDays($this->dias_licencia);
        }
        
        $diasRestantes = now()->diffInDays($fechaFin, true);
        return max(0, round($diasRestantes));
    }

    public function tiempoRestanteLicencia()
    {
        if (!$this->tieneLicenciaActiva()) {
            return [
                'dias' => 0,
                'horas' => 0,
                'minutos' => 0,
                'segundos' => 0,
                'total_segundos' => 0
            ];
        }

        // Usar fecha_fin_licencia si está disponible, sino calcularla
        if ($this->fecha_fin_licencia) {
            $fechaFin = $this->fecha_fin_licencia;
        } else {
            $fechaFin = $this->fecha_inicio_licencia->copy()->addDays($this->dias_licencia);
        }
        
        $ahora = now();
        $diferencia = $fechaFin->diff($ahora);
        
        // Si ya venció
        if ($ahora->gt($fechaFin)) {
            return [
                'dias' => 0,
                'horas' => 0,
                'minutos' => 0,
                'segundos' => 0,
                'total_segundos' => 0
            ];
        }
        
        // Calcular tiempo restante
        $totalSegundos = $ahora->diffInSeconds($fechaFin);
        $dias = floor($totalSegundos / 86400);
        $horas = floor(($totalSegundos % 86400) / 3600);
        $minutos = floor(($totalSegundos % 3600) / 60);
        $segundos = $totalSegundos % 60;
        
        return [
            'dias' => $dias,
            'horas' => $horas,
            'minutos' => $minutos,
            'segundos' => $segundos,
            'total_segundos' => $totalSegundos
        ];
    }

    public function asignarLicencia($dias)
    {
        $this->dias_licencia = $dias;
        $this->fecha_inicio_licencia = now();
        $this->fecha_fin_licencia = now()->addDays($dias);
        $this->save();
    }

    /**
     * Verificar si la cuenta está verificada
     */
    public function isVerificado(): bool
    {
        return $this->estado === self::ESTADO_VERIFICADO;
    }

    /**
     * Verificar si la cuenta está pendiente
     */
    public function isPendiente(): bool
    {
        return $this->estado === self::ESTADO_PENDIENTE;
    }

    /**
     * Verificar si la cuenta está rechazada
     */
    public function isRechazado(): bool
    {
        return $this->estado === self::ESTADO_RECHAZADO;
    }

    /**
     * Actualizar último acceso
     */
    public function actualizarUltimoAcceso(): void
    {
        $this->update(['ultimo_acceso' => now()]);
    }

    /**
     * Actualizar estado basado en la licencia
     */
    public function actualizarEstadoPorLicencia(): void
    {
        if ($this->tieneLicenciaActiva()) {
            // Si tiene licencia activa, asegurar que esté activo
            if ($this->estado !== 'activo') {
                $this->update(['estado' => 'activo']);
            }
        } else {
            // Si no tiene licencia activa, poner como inactivo
            if ($this->estado !== 'inactivo') {
                $this->update(['estado' => 'inactivo']);
            }
        }
    }

    /**
     * Scope para usuarios con licencia activa
     */
    public function scopeConLicenciaActiva($query)
    {
        return $query->where('dias_licencia', '>', 0)
                    ->where('fecha_inicio_licencia', '!=', null)
                    ->where(function($q) {
                        $q->where('fecha_fin_licencia', '>', now())
                          ->orWhere(function($subQ) {
                              $subQ->whereNull('fecha_fin_licencia')
                                   ->whereRaw('DATE_ADD(fecha_inicio_licencia, INTERVAL dias_licencia DAY) > NOW()');
                          });
                    });
    }
}