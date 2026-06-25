<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SliderAd extends Model
{
    use HasFactory;
    protected $table = 'slider_ads';
    protected $fillable = [
        'application_ad_id',
        'ar_title',
        'en_title',
        'ar_subtitle',
        'en_subtitle',
        'ar_button_text',
        'en_button_text',
        'action_type',
        'action_parameter',
        'media_type',
        'media_path',
        'cover_image',
        'ordering',
        'created_at',
        'updated_at',
        'status',
    ];
}
