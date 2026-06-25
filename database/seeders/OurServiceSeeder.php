<?php

namespace Database\Seeders;

use App\Enums\StatusEnum;
use App\Models\OurService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OurServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                "ar_title" => 'Sewing Atelier',
                "en_title" => 'Sewing Atelier',
                'ar_description' => 'High-quality manufacturing and sewing services to implement designs at subsidized prices',
                'en_description' => 'High-quality manufacturing and sewing services to implement designs at subsidized prices',
                'action_button' => 'https://www.google.com/',
                'status' => StatusEnum::ACTIVE,
                'type' => 'customer',
            ],
            [
                "ar_title" => 'Free Annual Boutique Expo',
                "en_title" => 'Free Annual Boutique Expo',
                'ar_description' => 'An opportunity to participate in events that bring designers together with customers.',
                'en_description' => 'An opportunity to participate in events that bring designers together with customers.',
                'action_button' => 'https://www.google.com/',
                'status' => StatusEnum::ACTIVE,
                'type' => 'designer',
            ],
            [
                "ar_title" => 'Fashion show service',
                "en_title" => 'Fashion show service',
                'ar_description' => 'Support designers by providing them with a studio + a fashion model to photograph their products at symbolic prices',
                'en_description' => 'Support designers by providing them with a studio + a fashion model to photograph their products at symbolic prices',
                'action_button' => 'https://www.google.com/',
                'status' => StatusEnum::ACTIVE,
                'type' => 'customer',
            ],
            [
                "ar_title" => 'Professional Photography Service',
                "en_title" => 'Professional Photography Service',
                "ar_description" => 'We provide professional product photography for designers and brands with high quality standards.',
                "en_description" => 'We provide professional product photography for designers and brands with high quality standards.',
                "action_button" => 'https://www.google.com/',
                "status" => StatusEnum::ACTIVE,
                "type" => 'designer',
            ],
        ];

        foreach ($services as $service) {
            OurService::updateOrCreate(
                ['en_title' => $service['en_title']],
                $service
            );
        }
    }
}
