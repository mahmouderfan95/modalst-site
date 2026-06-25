<?php

namespace Database\Seeders;

use App\Enums\StatusEnum;
use App\Models\Slider;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sliders = [
            [
                'ar_title' => 'مرحبًا بك في منصتنا',
                'en_title' => 'Welcome to Our Platform',
                'ar_subtitle' => 'أفضل مكان للتعلم والنمو',
                'en_subtitle' => 'Best place to learn and grow',
                'ar_button_text' => 'ابدأ الآن',
                'en_button_text' => 'Get Started',
                'action_type'  => 'product',
                'media_type'  => 'image',
                'media_path'  => 'https://picsum.photos/1200/400?random=1',
                'status'      => StatusEnum::ACTIVE,
                'ordering'       => 1,
                'slider_type'   => 'slider-section'
            ],
            [
                'ar_title' => 'شاهد المقدمة',
                'en_title' => 'Watch Our Intro',
                'ar_subtitle' => 'فيديو قصير عنّا',
                'en_subtitle' => 'A short video about us',
                'ar_button_text' => 'شاهد الان',
                'en_button_text' => 'Watch Now',
                'action_type'  => 'category',
                'media_type'  => 'image',
                'media_path'  => 'https://picsum.photos/1200/400?random=2',
                'status'      => StatusEnum::ACTIVE,
                'ordering'       => 1,
                'slider_type'   => 'slider-section'
            ],
            [
                'ar_title'    => null,
                'en_title'   => null,
                'ar_subtitle' => null,
                'en_subtitle'  => null,
                'en_button_text' => null,
                'ar_button_text' => null,
                'action_type'  => 'vendor',
                'media_type'  => 'image',
                'media_path'  => 'https://picsum.photos/1200/400?random=2',
                'status'      => StatusEnum::ACTIVE,
                'ordering'       => 1,
                'slider_type'   => 'highlight-section'
            ],
            [
                'ar_title'    => null,
                'en_title'   => null,
                'ar_subtitle' => null,
                'en_subtitle'  => null,
                'en_button_text' => null,
                'ar_button_text' => null,
                'action_type'  => 'vendor',
                'media_type'  => 'image',
                'media_path'  => 'https://picsum.photos/1200/400?random=5',
                'status'      => StatusEnum::ACTIVE,
                'ordering'       => 1,
                'slider_type'   => 'highlight-section'
            ],
            [
                'ar_title'    => null,
                'en_title'   => null,
                'ar_subtitle' => null,
                'en_subtitle'  => null,
                'en_button_text' => null,
                'ar_button_text' => null,
                'action_type'  => 'vendor',
                'media_type'  => 'image',
                'media_path'  => 'https://picsum.photos/1200/400?random=2',
                'status'      => StatusEnum::ACTIVE,
                'ordering'       => 1,
                'slider_type'   => 'highlight-section'
            ],
            [
                'ar_title'    => null,
                'en_title'   => null,
                'ar_subtitle' => null,
                'en_subtitle'  => null,
                'en_button_text' => null,
                'ar_button_text' => null,
                'action_type'  => 'vendor',
                'media_type'  => 'image',
                'media_path'  => 'https://picsum.photos/1200/400?random=2',
                'status'      => StatusEnum::ACTIVE,
                'ordering'       => 1,
                'slider_type'   => 'highlight-section'
            ]
        ];
        foreach ($sliders as $slider) {
            Slider::create($slider);
        }
    }
}
