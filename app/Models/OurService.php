<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OurService extends Model
{
    use HasFactory;
    protected $table = 'our_services';
    protected $fillable = [
      'ar_title',
      'en_title',
      'ar_description',
      'en_description',
      'action_button',
      'status',
      'type'
    ];
}
