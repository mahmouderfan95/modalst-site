<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory;
    protected $table = 'sliders';
    protected $fillable = [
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
        'slider_type'
    ];
    public function getMediaUrlAttribute() : string
    {
        return $this->media_file == null ? asset('storage/images/default.png') :asset('storage/uploads/sliders/' . $this->media_file) ;
    }
}
