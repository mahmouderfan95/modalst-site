<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CouponCode extends Model
{
    use HasFactory;
    protected $table = 'coupon_codes';
    protected $fillable = [
      'code',
      'value_type',
      'value',
      'currency_id',
      'added_by',
      'added_vendor_id',
      'added_admin_id',
      'added_for',
      'for_product_id',
      'for_vendor_id',
      'start_at',
      'end_at',
      'usage_count',
      'status',
    ];
}
