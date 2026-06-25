<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Continent extends Model
{
    use HasFactory;
    protected $table = 'continents';
    protected $fillable = [
      'en_name',
      'ar_name',
      'status',
      'created_at',
      'updated_at'
    ];
    public function countries() : HasMany
    {
        return $this->hasMany(Country::class, 'continent_id');
    }
}
