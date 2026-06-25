<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    use HasFactory;
    protected $table = 'carts';
    protected $fillable = [
      'user_id',
      'vendor_id',
      'user_currency_id',
      'vendor_currency_id',
      'application_commission_type',
      'application_commission_value',
      'coupon_code',
      'coupon_code_value',
      'coupon_currency_id',
      'coupon_added_by',
      'coupon_json',
      'currency_rates_json',
      'status',
      'total'
    ];
    public function items() : HasMany
    {
        return $this->hasMany(CartItem::class, 'cart_id');
    }
    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function vendor() : BelongsTo
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }
    public function calcTotal(): void
    {
        $items = $this->items()->get();

        $total = $items->sum(function ($item) {
            $price = $item->product_json['price'] ?? 0;

            if (!empty($item->product_discount_json['new_price'])) {
                $price = $item->product_discount_json['new_price'];
            }

            return $price * $item->quantity;
        });

        $this->update(['total' => $total]);
    }
}
