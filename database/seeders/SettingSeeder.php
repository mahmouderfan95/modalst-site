<?php

namespace Database\Seeders;

use App\Models\GeneralSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $setting = GeneralSetting::create([
           'ar_name' => 'MODALST',
           'en_name' => 'MODALST',
           'ar_description' => null,
           'en_description' => null,
           'ar_company_name' => 'MODALST',
           'en_company_name' => 'MODALST',
           'ar_address' => 'الكويت',
           'en_address' => 'kuwait',
           'mobile' => '+96599996087',
           'email' => 'Modalst@hotmail.com',
            'whatsapp' => null,
            'fax' => null,
            'telephone' => null,
            'viber' => null,
            'snapchat' => null,
            'facebook' => null,
            'twitter' => null,
            'instagram' => null,
            'google' => null,
            'linkedin' => null,
            'youtube' => null,
            'tiktok' => null,
            'google_play_url' => null,
            'app_store_url' => null,
        ]);
    }
}
