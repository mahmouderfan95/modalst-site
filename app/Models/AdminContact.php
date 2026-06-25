<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminContact extends Model
{
    use HasFactory;
    protected $table = 'admin_contacts';
    protected $fillable = [
        'user_id',
        'full_name',
        'email',
        'subject',
        'content',
        'reply',
        'status',
    ];
    protected $casts = [
      'content' => 'string',
      'reply' => 'string',
    ];

}
