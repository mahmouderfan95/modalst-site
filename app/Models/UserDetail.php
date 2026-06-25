<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserDetail extends Model
{
    use HasFactory;
    protected $table = 'user_details';
    protected $fillable = [
        'user_id',
        'date_of_birth',
        'interest_type',
        'theme_mode',
        'stores_mode',
        'notification_mode',
        'email_promotion_mode',
        'email_stock_favorite_mode',
        'email_newly_added_favorite_mode',
        'is_deleted',
        'created_at',
        'updated_at',
    ];
    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
