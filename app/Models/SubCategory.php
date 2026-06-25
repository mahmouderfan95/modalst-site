<?php

namespace App\Models;

use App\Enums\StatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubCategory extends Model
{
    use HasFactory;
    protected $table = 'sub_categories';
    protected $fillable = [
      'category_id',
      'en_name',
      'ar_name',
      'image',
      'ordering',
      'status',
      'created_at',
      'updated_at',
    ];
    public function category() : BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function scopeActive($query)
    {
        return $query->where('status',StatusEnum::ACTIVE);
    }
}
