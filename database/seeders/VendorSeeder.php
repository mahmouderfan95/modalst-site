<?php

namespace Database\Seeders;

use App\Enums\StatusEnum;
use App\Enums\UserTypeEnum;
use App\Models\User;
use App\Models\VendorDetail;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class VendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vendors = [
            [
                'full_name'        => 'Ahmed Ali',
                'email'            => 'vendor1@example.com',
                'password'         => Hash::make('password123'),
                'role_id'          => 3,
                'country_id'       => 1, // Egypt
                'currency_id'      => 3, // EGP
                'phone_code_id'    => 1, // +20
                'legal_store_name' => 'TechZone Electronics LLC',
                'brand_name'       => 'TechZone',
            ],
            [
                'full_name'        => 'Sara Mohamed',
                'email'            => 'vendor2@example.com',
                'password'         => Hash::make('password123'),
                'role_id'          => 3,
                'country_id'       => 2, // Saudi
                'currency_id'      => 2, // SAR
                'phone_code_id'    => 2, // +966
                'legal_store_name' => 'StyleHub Fashion Trading',
                'brand_name'       => 'StyleHub',
            ],
            [
                'full_name'        => 'Mona Hassan',
                'email'            => 'vendor3@example.com',
                'password'         => Hash::make('password123'),
                'role_id'          => 3,
                'country_id'       => 3, // UAE
                'currency_id'      => 4, // AED
                'phone_code_id'    => 3, // +971
                'legal_store_name' => 'BeautyLine Cosmetics',
                'brand_name'       => 'BeautyLine',
            ],
            [
                'full_name'        => 'Khaled Youssef',
                'email'            => 'vendor4@example.com',
                'password'         => Hash::make('password123'),
                'role_id'          => 3,
                'country_id'       => 2, // Saudi
                'currency_id'      => 2, // SAR
                'phone_code_id'    => 2, // +966
                'legal_store_name' => 'HomeMart Stores',
                'brand_name'       => 'HomeMart',
            ],
            [
                'full_name'        => 'Omar Farouk',
                'email'            => 'vendor5@example.com',
                'password'         => Hash::make('password123'),
                'role_id'          => 3,
                'country_id'       => 1, // Egypt
                'currency_id'      => 3, // EGP
                'phone_code_id'    => 1, // +20
                'legal_store_name' => 'GadgetWorld Trading',
                'brand_name'       => 'GadgetWorld',
            ],
            [
                'full_name'        => 'Laila Al Mansouri',
                'email'            => 'vendor6@example.com',
                'password'         => Hash::make('password123'),
                'role_id'          => 3,
                'country_id'       => 3, // UAE
                'currency_id'      => 4, // AED
                'phone_code_id'    => 3, // +971
                'legal_store_name' => 'Elite Decor Furnishings',
                'brand_name'       => 'EliteDecor',
            ],
            [
                'full_name'        => 'Hassan Ibrahim',
                'email'            => 'vendor7@example.com',
                'password'         => Hash::make('password123'),
                'role_id'          => 3,
                'country_id'       => 1, // Egypt
                'currency_id'      => 3, // EGP
                'phone_code_id'    => 1, // +20
                'legal_store_name' => 'FreshMart Food Supplies',
                'brand_name'       => 'FreshMart',
            ],
            [
                'full_name'        => 'Fatima Al Harbi',
                'email'            => 'vendor8@example.com',
                'password'         => Hash::make('password123'),
                'role_id'          => 3,
                'country_id'       => 2, // Saudi
                'currency_id'      => 2, // SAR
                'phone_code_id'    => 2, // +966
                'legal_store_name' => 'Glow Beauty & Skincare',
                'brand_name'       => 'GlowBeauty',
            ],
        ];

        foreach ($vendors as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'full_name'     => $data['full_name'],
                    'password'      => $data['password'],
                    'role_id'       => $data['role_id'],
                    'country_id'    => $data['country_id'],
                    'currency_id'   => $data['currency_id'],
                    'phone_code_id' => $data['phone_code_id'],
                ]
            );

            VendorDetail::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'legal_store_name' => $data['legal_store_name'],
                    'brand_name'       => $data['brand_name'],
                    'status'           => 'approve',
                ]
            );
        }
    }
}
