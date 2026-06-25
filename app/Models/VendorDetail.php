<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VendorDetail extends Model
{
    use HasFactory;
    public $table = 'vendor_details';
    protected $fillable = [
      'user_id',
      'legal_store_name',
      'brand_name',
      'ar_store_description',
      'en_store_description',
        'identification_method',
        'identification_file',
        'store_type',
        'application_commission_type',
        'application_commission_value',
        'show_store_followers',
        'show_store_sales_quantitiy',
        'show_store_stock_quantitiy',
        'show_store_rating_and_reviews',
        'status',
        'theme_mode',
        'notification_mode',
        'dhl_insurance',
        'show_call',
        'views',
        'size_chart',
        'created_at',
        'updated_at',
    ];
    public function user() :BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
