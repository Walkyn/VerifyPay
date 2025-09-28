<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationView extends Model
{
    protected $fillable = [
        'user_id',
        'transaction_id',
        'viewed_at',
        'overlay_viewed',
        'header_viewed',
    ];

    protected $casts = [
        'viewed_at' => 'datetime',
        'overlay_viewed' => 'boolean',
        'header_viewed' => 'boolean',
    ];

    /**
     * Relación con el usuario
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación con la transacción
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaccion::class, 'transaction_id');
    }

    /**
     * Marcar una transacción como vista para un usuario
     */
    public static function markAsViewed(int $userId, int $transactionId): bool
    {
        return static::updateOrCreate(
            [
                'user_id' => $userId,
                'transaction_id' => $transactionId,
            ],
            [
                'viewed_at' => now(),
            ]
        ) !== null;
    }

    /**
     * Marcar múltiples transacciones como vistas
     */
    public static function markMultipleAsViewed(int $userId, array $transactionIds): int
    {
        $count = 0;
        foreach ($transactionIds as $transactionId) {
            if (static::markAsViewed($userId, $transactionId)) {
                $count++;
            }
        }
        return $count;
    }

    /**
     * Obtener las transacciones vistas por un usuario
     */
    public static function getViewedTransactionIds(int $userId): array
    {
        return static::where('user_id', $userId)
            ->pluck('transaction_id')
            ->toArray();
    }

    /**
     * Verificar si una transacción ha sido vista por un usuario
     */
    public static function isViewed(int $userId, int $transactionId): bool
    {
        return static::where('user_id', $userId)
            ->where('transaction_id', $transactionId)
            ->exists();
    }

    /**
     * Marcar una transacción del overlay como vista por el usuario
     */
    public static function markOverlayAsViewed(int $userId, int $transactionId): bool
    {
        return static::updateOrCreate(
            [
                'user_id' => $userId,
                'transaction_id' => $transactionId,
            ],
            [
                'overlay_viewed' => true,
                'viewed_at' => now(),
            ]
        ) !== null;
    }

    /**
     * Marcar múltiples transacciones del overlay como vistas por el usuario
     */
    public static function markMultipleOverlayAsViewed(int $userId, array $transactionIds): int
    {
        $count = 0;
        foreach ($transactionIds as $transactionId) {
            if (static::markOverlayAsViewed($userId, $transactionId)) {
                $count++;
            }
        }
        return $count;
    }

    /**
     * Obtener las transacciones del overlay que ya fueron vistas por el usuario
     */
    public static function getOverlayViewedTransactionIds(int $userId): array
    {
        return static::where('user_id', $userId)
            ->where('overlay_viewed', true)
            ->pluck('transaction_id')
            ->toArray();
    }

    /**
     * Verificar si una transacción del overlay ya fue vista por el usuario
     */
    public static function isOverlayViewed(int $userId, int $transactionId): bool
    {
        return static::where('user_id', $userId)
            ->where('transaction_id', $transactionId)
            ->where('overlay_viewed', true)
            ->exists();
    }

    /**
     * Marcar una transacción del header como vista por el usuario
     */
    public static function markHeaderAsViewed(int $userId, int $transactionId): bool
    {
        return static::updateOrCreate(
            [
                'user_id' => $userId,
                'transaction_id' => $transactionId,
            ],
            [
                'header_viewed' => true,
                'viewed_at' => now(),
            ]
        ) !== null;
    }

    /**
     * Marcar múltiples transacciones del header como vistas por el usuario
     */
    public static function markMultipleHeaderAsViewed(int $userId, array $transactionIds): int
    {
        $count = 0;
        foreach ($transactionIds as $transactionId) {
            if (static::markHeaderAsViewed($userId, $transactionId)) {
                $count++;
            }
        }
        return $count;
    }

    /**
     * Obtener las transacciones del header que ya fueron vistas por el usuario
     */
    public static function getHeaderViewedTransactionIds(int $userId): array
    {
        return static::where('user_id', $userId)
            ->where('header_viewed', true)
            ->pluck('transaction_id')
            ->toArray();
    }

    /**
     * Verificar si una transacción del header ya fue vista por el usuario
     */
    public static function isHeaderViewed(int $userId, int $transactionId): bool
    {
        return static::where('user_id', $userId)
            ->where('transaction_id', $transactionId)
            ->where('header_viewed', true)
            ->exists();
    }
}