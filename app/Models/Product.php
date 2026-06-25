<?php

namespace App\Models;

use App\Enums\StatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use function App\Helpers\getCurrency;

class Product extends Model
{
    use HasFactory;
    protected $table = 'products';
    protected $fillable = [
        'ar_name',
        'en_name',
        'ar_description',
        'en_description',
        'category_id',
        'sub_category_id',
        'extra_sub_category_id',
        'extra_extra_sub_category_id',
        'vendor_id',
        'currency_id',
        'price',
        'ar_return_exchange_policy',
        'en_return_exchange_policy',
        'delivery_estimation_in_days',
        'stock_status',
        'available_quantity',
        'status',
        'views',
        'return_exchange_type',
        'eligible_for_pre_order',
        'is_product_for_kids',
        'created_at',
        'updated_at',
    ];
    protected $appends = ['is_fav'];
    public function category() :BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function subCategory() :BelongsTo
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }
    public function extraSubCategory() :BelongsTo
    {
        return $this->belongsTo(ExtraSubCategory::class, 'extra_sub_category_id');
    }
    public function extraExtraSubCategory() :BelongsTo
    {
        return $this->belongsTo(ExtraExtraSubCategory::class, 'extra_extra_sub_category_id');
    }
    public function vendor() :BelongsTo
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }
    public function currency() :BelongsTo
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }
    public function media() : HasMany
    {
        return $this->hasMany(ProductAttachment::class, 'product_id');
    }
    public function attributeOptions() :BelongsToMany
    {
        return $this->belongsToMany(AttributeOption::class, 'product_attribute_options');
    }
    public function discounts() :HasMany
    {
        return $this->hasMany(ProductDiscount::class, 'product_id');
    }
    public function favoredByUsers(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'user_product_whitelists',
            'product_id',
            'user_id',
        )->withTimestamps();
    }
    public function getIsFavAttribute()
    {
        $user = auth('sanctum')->user();

        if (!$user) {
            return false;
        }

        return $user->favorites()->where('product_id', $this->id)->exists();
    }
    public function getConvertedPriceAttribute()
    {
        $currency = \App\Helper\getCurrency();


        if (!$currency) {
            return [
                'price' => $this->price,
                'iso'   => optional($this->currency)->iso,
            ];
        }

        $productRate = DB::table('currency_rates')
            ->where('currency_id', $this->currency_id)
            ->where('status', StatusEnum::ACTIVE)
            ->value('change_factor');

        if (!$productRate || !$currency['rate']) {
            return [
                'price' => $this->price,
                'iso'   => optional($this->currency)->iso,
            ];
        }

        $priceInBase = $this->price / $productRate;
        $converted   = round($priceInBase * $currency['rate'], 2);

        return [
            'price' => $converted,
            'iso'   => $currency['iso'],
        ];
    }
    public function getPriceAfterDiscountAttribute()
    {
        $discount = $this->discounts()->orderByDesc('id')->first();

        if ($discount && $discount->new_price) {
            return $discount->new_price;
        }

        return $this->price;
    }
    public function getConvertedPriceAfterDiscountAttribute()
    {
        $currency = \App\Helper\getCurrency();

        $discount = $this->discounts()->orderByDesc('id')->first();
        $price = $discount && $discount->new_price ? $discount->new_price : $this->price;

        if (!$currency) {
            return [
                'price' => $price,
                'iso'   => optional($this->currency)->iso,
            ];
        }

        $productRate = DB::table('currency_rates')
            ->where('currency_id', $this->currency_id)
            ->where('status', StatusEnum::ACTIVE)
            ->value('change_factor');

        if (!$productRate || !$currency['rate']) {
            return [
                'price' => $price,
                'iso'   => optional($this->currency)->iso,
            ];
        }

        $priceInBase = $price / $productRate;
        $converted   = round($priceInBase * $currency['rate'], 2);

        return [
            'price' => $converted,
            'iso'   => $currency['iso'],
        ];
    }
}
