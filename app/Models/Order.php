<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    protected $fillable = [
        'code', 'customer_name', 'phone', 'email', 'address', 'notes',
        'payment_method', 'subtotal', 'delivery_fee', 'total', 'status',
    ];

    protected $casts = [
        'subtotal'     => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'total'        => 'decimal:2',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** Create an order + its lines in one transaction. */
    public static function placeOrder(array $attributes, array $lines): self
    {
        return DB::transaction(function () use ($attributes, $lines) {
            $order = static::create($attributes + ['status' => 'pending']);

            foreach ($lines as $line) {
                $order->items()->create([
                    'food_item_id' => $line['food_item_id'],
                    'name'         => $line['name'],
                    'price'        => $line['price'],
                    'quantity'     => $line['quantity'],
                ]);
            }

            return $order;
        });
    }

    /** Generate a unique human-friendly order code (ORD-XXXXXX). */
    public static function uniqueCode(): string
    {
        do {
            $code = 'ORD-' . strtoupper(bin2hex(random_bytes(3)));
        } while (static::where('code', $code)->exists());

        return $code;
    }

    public static function statusCounts(): array
    {
        return static::query()
            ->selectRaw('status, COUNT(*) AS c')
            ->groupBy('status')
            ->pluck('c', 'status')
            ->all();
    }

    public static function revenue(): float
    {
        return (float)static::query()->where('status', '!=', 'cancelled')->sum('total');
    }
}
