<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneralSetting extends Model
{
    use HasFactory;
    protected $table = 'general_settings';
    protected $fillable = [
        'ar_name',
        'en_name',
        'ar_description',
        'en_description',
        'ar_company_name',
        'en_company_name',
        'ar_address',
        'en_address',
        'mobile',
        'email',
        'fax',
        'telephone',
        'whatsapp',
        'viber',
        'snapchat',
        'facebook',
        'twitter',
        'instagram',
        'google',
        'linkedin',
        'youtube',
        'tiktok',
        'google_play_url',
        'app_store_url',
        'application_commission',
        'app_logo',
        'store_type',
        'loyalty_program_status',
        'allow_show_visitors_in_application_home',
        'home_visitor_count',
        'status'
    ];
}
