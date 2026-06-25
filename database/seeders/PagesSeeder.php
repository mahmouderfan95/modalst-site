<?php

namespace Database\Seeders;

use App\Enums\StatusEnum;
use App\Models\Page;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'key' => 'privacy_policy',
                'ar_name' => 'سياسة الخصوصية',
                'en_name' => 'Privacy Policy',
                'ar_value' => '<h1>سياسة الخصوصية</h1><p>هذا النص هو مثال لسياسة الخصوصية...</p>',
                'en_value' => '<h1>Privacy Policy</h1><p>This is a sample privacy policy text...</p>',
                'status' => StatusEnum::ACTIVE,
            ],
            [
                'key' => 'terms_conditions',
                'ar_name' => 'الشروط والأحكام',
                'en_name' => 'Terms and Conditions',
                'ar_value' => '<h1>الشروط والأحكام</h1><p>هذا النص هو مثال للشروط والأحكام...</p>',
                'en_value' => '<h1>Terms and Conditions</h1><p>This is a sample terms and conditions text...</p>',
                'status' => StatusEnum::ACTIVE,
            ],
            [
                'key' => 'about_us',
                'ar_name' => 'من نحن',
                'en_name' => 'About Us',
                'ar_value' => '<h1>من نحن</h1><p>هذا النص هو مثال لصفحة من نحن...</p>',
                'en_value' => '<h1>About Us</h1><p>This is a sample about us text...</p>',
                'status' => StatusEnum::ACTIVE,
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(
                ['key' => $page['key']],
                $page
            );
        }
    }
}
