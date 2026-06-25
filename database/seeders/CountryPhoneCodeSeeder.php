<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountryPhoneCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('country_phone_codes')->insert([
            [
                'country_id' => 1,
                'code' => '20',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_id' => 5,
                'code' => '965',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_id' => 4,
                'code' => '971',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
