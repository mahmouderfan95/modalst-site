<?php

namespace Database\Seeders;

use App\Enums\StatusEnum;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'id'        => 1,
                'ar_name'      => 'إلكترونيات',
                'en_name'      => 'Electronics',
                'status'    => StatusEnum::ACTIVE,
                'image'     => 'https://picsum.photos/seed/electronics/600/400',
                'ordering'     => 1,
            ],
            [
                'id'        => 2,
                'ar_name'      => 'موبايلات',
                'en_name'      => 'Mobiles',
                'status'    => StatusEnum::ACTIVE,
                'image'     => 'https://picsum.photos/seed/mobiles/600/400',
                'ordering'     => 2,
            ],
            [
                'id'        => 3,
                'ar_name'      => 'لاب توب',
                'en_name'      => 'Laptops',
                'status'    => StatusEnum::ACTIVE,
                'image'     => 'https://picsum.photos/seed/laptops/600/400',
                'ordering'     => 3,
            ],
            [
                'id'        => 4,
                'ar_name'      => 'Fashion',
                'en_name'      => 'Fashion',
                'status'    => StatusEnum::ACTIVE,
                'image'     => 'https://picsum.photos/seed/fashion/600/400',
                'ordering'     => 4,
            ],
            [
                'id'        => 5,
                'ar_name'      => 'رجال',
                'en_name'      => 'Men',
                'status'    => StatusEnum::ACTIVE,
                'image'     => 'https://picsum.photos/seed/men/600/400',
                'ordering'     => 5,
            ],
            [
                'id'        => 6,
                'ar_name'      => 'سيدات',
                'en_name'      => 'Women',
                'status'    => StatusEnum::ACTIVE,
                'image'     => 'https://picsum.photos/seed/women/600/400',
                'ordering'     => 6,
            ],
        ];

        foreach ($categories as $data) {
            Category::updateOrCreate(['id' => $data['id']], $data);
        }

    }
}
