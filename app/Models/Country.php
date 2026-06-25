<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Country extends Model
{
    use HasFactory;
    protected $table = 'countries';
    protected $fillable = [
        'continent_id',
        'en_name',
        'ar_name',
        'flag_image',
        'native_name',
        'iso_code',
        'ordering',
        'status',
        'created_at',
        'updated_at',
    ];
    public function continent() : BelongsTo
    {
        return $this->belongsTo(Continent::class, 'continent_id');
    }
}
