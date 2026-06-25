<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CountryPhoneCode extends Model
{
    use HasFactory;
    protected $table = 'country_phone_codes';
    protected $fillable = [
        'country_id',
        'code',
        'status',
        'created_at',
        'updated_at'
    ];
    public function country() : BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id');
    }
}
