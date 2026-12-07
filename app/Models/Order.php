<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'order_number',
    'total_price',
    'address',
    'payment_method',
    'payment_proof',
    'status',
    'cancelled_at',
    'cancellation_reason',
])]
class Order extends Model
{
    public const CONFIRMATION_TIMEOUT_HOURS = 24;

    public const STATUS_PENDING = 'Menunggu Pembayaran';

    public const STATUS_PROCESSING = 'Diproses';

    public const STATUS_SHIPPED = 'Dikirim';

    public const STATUS_COMPLETED = 'Selesai';

    public const STATUS_CANCELLED = 'Dibatalkan';

    /**
     * Get all valid order statuses.
     *
     * @return array<int, string>
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_PENDING,
            self::STATUS_PROCESSING,
            self::STATUS_SHIPPED,
            self::STATUS_COMPLETED,
            self::STATUS_CANCELLED,
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_price' => 'decimal:2',
            'cancelled_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<OrderDetail, $this>
     */
    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function confirmationDeadline(): ?\Illuminate\Support\Carbon
    {
        return $this->created_at?->copy()->addHours(self::CONFIRMATION_TIMEOUT_HOURS);
    }
}
