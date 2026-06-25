<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CartItem extends Model
{
    use HasFactory;
    protected $table = 'cart_items';
    protected $fillable = [
      'cart_id',
      'product_id',
      'quantity',
      'user_currency_price',
      'vendor_currency_price',
      'user_currency_discount_price',
      'vendor_currency_discount_price',
      'product_json',
      'product_attribue_options_json',
      'product_discount_json',
      'notes'
    ];
    protected $casts = [
        'product_json' => 'array',
        'product_attribute_options_json' => 'array',
        'product_discount_json' => 'array',
    ];
    public function cart() : BelongsTo
    {
        return $this->belongsTo(Cart::class, 'cart_id');
    }
    public function product() : BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
    public function attributeOptions(): BelongsToMany
    {
        return $this->belongsToMany(
            AttributeOption::class,
            'cart_item_attribute_options',
            'cart_item_id',
            'attribute_option_id'
        );
    }
}
