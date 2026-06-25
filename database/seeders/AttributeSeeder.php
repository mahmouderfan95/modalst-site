<?php

namespace Database\Seeders;

use App\Enums\StatusEnum;
use App\Models\Attribute;
use App\Models\AttributeOption;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AttributeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $colorAttribute = Attribute::create([
            'ar_name' => 'اللون',
            'en_name' => 'Color',
            'type' => 'color',
            'status' => StatusEnum::ACTIVE,
        ]);

        $colors = [
            [
                'ar_name' => 'أحمر',
                'en_name' => 'Red',
                'value' => '#FF0000',
            ],
            [
                'ar_name' => 'أخضر',
                'en_name' => 'Green',
                'value' => '#00FF00',
            ],
            [
                'ar_name' => 'أزرق',
                'en_name' => 'Blue',
                'value' => '#0000FF',
            ],
        ];

        foreach ($colors as $color) {
            AttributeOption::create([
                'attribute_id' => $colorAttribute->id,
                'ar_name' => $color['ar_name'],
                'en_name' => $color['en_name'],
                'value' => $color['value'],
                'status' => StatusEnum::ACTIVE,
            ]);
        }

        // Attribute: Size
        $sizeAttribute = Attribute::create([
            'ar_name' => 'المقاس',
            'en_name' => 'Size',
            'type' => 'select',
            'status' => 'active',
        ]);

        $sizes = [
            ['en_name' => 'Small', 'ar_name' => 'Small'],
            ['en_name' => 'Medium', 'ar_name' => 'Medium'],
            ['en_name' => 'Large', 'ar_name' => 'Large'],
            ['en_name' => 'X-Large', 'ar_name' => 'X-Large'],
        ];

        foreach ($sizes as $size) {
            AttributeOption::create([
                'attribute_id' => $sizeAttribute->id,
                'ar_name' => $size['ar_name'],
                'en_name' => $size['en_name'],
                'value' => null,
                'status' => 'active',
            ]);
        }
    }
}
