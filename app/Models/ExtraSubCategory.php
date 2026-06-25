<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExtraSubCategory extends Model
{
    use HasFactory;
    protected $table = 'sub_categories';
    protected $fillable = [
        'sub_category_id',
        'en_name',
        'ar_name',
        'image',
        'ordering',
        'status',
        'created_at',
        'updated_at',
    ];
    public function Subcategory() : BelongsTo
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }
}
