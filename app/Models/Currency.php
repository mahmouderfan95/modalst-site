<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Currency extends Model
{
    use HasFactory;
    public $table = 'currencies';
    protected $fillable = [
        'en_name',
        'ar_name',
        'iso',
        'status',
        'created_at',
        'updated_at',
    ];
    public function rates() : HasMany
    {
        return $this->hasMany(CurrencyRate::class, 'currency_id');
    }
}
