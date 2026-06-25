<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AttributeOption extends Model
{
    use HasFactory;
    public $table = 'attribute_options';
    protected $fillable = [
      'attribute_id',
      'ar_name',
      'en_name',
      'value',
      'status',
      'created_at',
      'updated_at',
    ];
    public function attribute() : BelongsTo
    {
        return $this->belongsTo(Attribute::class, 'attribute_id');
    }
    public function products() : BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_attribute_options');
    }
}
