<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('countries')->insert([
            [
                'continent_id' => 1, // Africa
                'ar_name' => 'مصر',
                'en_name' => 'Egypt',
                'flag_image' => 'flags/eg.png',
                'native_name' => 'مصر',
                'iso_code' => 'EG',
                'ordering' => 1,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'continent_id' => 2, // Europe
                'ar_name' => 'فرنسا',
                'en_name' => 'France',
                'flag_image' => 'flags/fr.png',
                'native_name' => 'France',
                'iso_code' => 'FR',
                'ordering' => 2,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'continent_id' => 3, // Asia
                'ar_name' => 'السعودية',
                'en_name' => 'Saudi Arabia',
                'flag_image' => 'flags/sa.png',
                'native_name' => 'المملكة العربية السعودية',
                'iso_code' => 'SA',
                'ordering' => 3,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'continent_id' => 3, // Asia
                'ar_name'      => 'الإمارات',
                'en_name'      => 'United Arab Emirates',
                'flag_image'   => 'flags/ae.png',
                'native_name'  => 'الإمارات العربية المتحدة',
                'iso_code'     => 'AE',
                'ordering'     => 4,
                'status'       => 'active',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'continent_id' => 3, // Asia
                'ar_name'      => 'الكويت',
                'en_name'      => 'Kuwait',
                'flag_image'   => 'flags/kw.png',
                'native_name'  => 'الكويت',
                'iso_code'     => 'KW',
                'ordering'     => 5,
                'status'       => 'active',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ]);
    }
}
