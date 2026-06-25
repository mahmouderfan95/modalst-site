<?php

namespace App\Models;

use App\Enums\StatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Category extends Model
{
    use HasFactory,HasTranslations;
    public $table = 'categories';
    protected $fillable = [
      'en_name',
       'ar_name',
        'image',
        'status',
        'ordering',
        'created_at',
        'updated_at',
    ];
    public function products() : HasMany
    {
        return $this->hasMany(Product::class, 'category_id');
    }
    public function scopeActive($query)
    {
        return $query->where('status',StatusEnum::ACTIVE);
    }
    public function getImageUrlAttribute() : string
    {
        return $this->image == null ? asset('storage/images/default.png') :asset('storage/uploads/categories/' . $this->image) ;
    }
}
