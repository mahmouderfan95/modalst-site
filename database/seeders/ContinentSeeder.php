<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContinentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('continents')->insert([
            [
                'ar_name' => 'أفريقيا',
                'en_name' => 'Africa',
                'status'  => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ar_name' => 'أوروبا',
                'en_name' => 'Europe',
                'status'  => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ar_name' => 'آسيا',
                'en_name' => 'Asia',
                'status'  => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ar_name' => 'أمريكا الشمالية',
                'en_name' => 'North America',
                'status'  => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ar_name' => 'أمريكا الجنوبية',
                'en_name' => 'South America',
                'status'  => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ar_name' => 'أستراليا',
                'en_name' => 'Australia',
                'status'  => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ar_name' => 'القارة القطبية الجنوبية',
                'en_name' => 'Antarctica',
                'status'  => 'inactive',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
