<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JoinUs extends Model
{
    use HasFactory;
    protected $table = 'join_us';
    protected $fillable = [
      'full_name',
      'email',
      'phone_code',
      'mobile',
      'country',
      'instagram',
      'details',
      'status',
    ];
}
