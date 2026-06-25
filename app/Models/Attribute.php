<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Attribute extends Model
{
    use HasFactory;
   protected $table = 'attributes';
    protected $fillable = [
      'ar_name',
      'en_name',
      'status',
      'type',
      'created_at',
      'updated_at',
    ];
    public function options() : HasMany
    {
        return $this->hasMany(AttributeOption::class, 'attribute_id');
    }
}
