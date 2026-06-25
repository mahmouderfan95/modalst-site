<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExtraExtraSubCategory extends Model
{
    use HasFactory;
    protected $table = 'extra_extra_sub_categories';
    protected $fillable = [
        'extra_sub_category_id',
        'en_name',
        'ar_name',
        'code',
        'image',
        'ordering',
        'status',
        'created_at',
        'updated_at',
    ];
    public function ExtraSubcategory() : BelongsTo
    {
        return $this->belongsTo(ExtraSubCategory::class, 'extra_sub_category_id');
    }
}
