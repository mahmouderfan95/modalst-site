<?php

namespace Database\Seeders;

use App\Enums\StatusEnum;
use App\Models\Attribute;
use App\Models\AttributeOption;
use App\Models\Category;
use App\Models\Currency;
use App\Models\Product;
use App\Models\ProductAttributeOption;
use App\Models\ProductAttachment;
use App\Models\User;
use App\Models\VendorDetail;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vendor   = User::where('role_id', 3)
            ->where('is_admin', 0)
            ->where('status', StatusEnum::ACTIVE)
            ->first();

        $category = Category::where('en_name', 'Fashion')->first();
        $currency = Currency::where('iso', 'SAR')->first();

        $products = [
            [
                'ar_name' => 'تي شيرت رجالي',
                'en_name' => 'Men T-Shirt',
                'ar_description' => 'تي شيرت قطني كاجوال',
                'en_description' => 'Cotton casual T-shirt',
                'price' => 25.00,
                'category_id' => $category->id,
                'delivery_estimation_in_days' => 3,
                'stock_status' => 'in_stock',
                'available_quantity' => 100,
                'status' => 'active',
                'images' => [
                    'https://picsum.photos/600/800?random=101',
                    'https://picsum.photos/600/800?random=102',
                ],
                'attribute_option_ids' => [1, 2, 3],
            ],
            [
                'ar_name' => 'فستان نسائي',
                'en_name' => 'Women Dress',
                'ar_description' => 'فستان سهرة أنيق',
                'en_description' => 'Elegant evening dress',
                'price' => 120.00,
                'category_id' => $category->id,
                'delivery_estimation_in_days' => 5,
                'stock_status' => 'in_stock',
                'available_quantity' => 40,
                'status' => 'active',
                'images' => [
                    'https://picsum.photos/600/800?random=103',
                    'https://picsum.photos/600/800?random=104',
                ],
                'attribute_option_ids' => [3, 2, 5]
            ],
            [
                'ar_name' => 'جاكيت أطفال',
                'en_name' => 'Kids Jacket',
                'ar_description' => 'جاكيت شتوي دافئ للأطفال',
                'en_description' => 'Warm winter jacket',
                'price' => 45.50,
                'category_id' => $category->id,
                'delivery_estimation_in_days' => 4,
                'stock_status' => 'in_stock',
                'available_quantity' => 60,
                'status' => 'active',
                'images' => [
                    'https://picsum.photos/600/800?random=105',
                    'https://picsum.photos/600/800?random=106',
                ],
                'attribute_option_ids' => [1,3,4]
            ],
            [
                'ar_name' => 'حذاء رياضي رجالي',
                'en_name' => 'Men Sneakers',
                'ar_description' => 'حذاء رياضي مريح للمشي والجري',
                'en_description' => 'Comfortable sneakers for running',
                'price' => 70.00,
                'category_id' => $category->id,
                'delivery_estimation_in_days' => 3,
                'stock_status' => 'in_stock',
                'available_quantity' => 80,
                'status' => 'active',
                'images' => [
                    'https://picsum.photos/600/800?random=107',
                    'https://picsum.photos/600/800?random=108',
                ],
                'attribute_option_ids' => [2,3]
            ],
            [
                'ar_name' => 'ساعة يد نسائية',
                'en_name' => 'Women Watch',
                'ar_description' => 'ساعة أنيقة ضد الماء',
                'en_description' => 'Elegant waterproof watch',
                'price' => 150.00,
                'category_id' => $category->id,
                'delivery_estimation_in_days' => 6,
                'stock_status' => 'in_stock',
                'available_quantity' => 30,
                'status' => 'active',
                'images' => [
                    'https://picsum.photos/600/800?random=109',
                    'https://picsum.photos/600/800?random=110',
                ],
                'attribute_option_ids' => [4,5]
            ],
            [
                'ar_name' => 'حقيبة ظهر',
                'en_name' => 'Backpack',
                'ar_description' => 'حقيبة ظهر للمدرسة أو السفر',
                'en_description' => 'Durable backpack for school or travel',
                'price' => 55.00,
                'category_id' => $category->id,
                'delivery_estimation_in_days' => 4,
                'stock_status' => 'in_stock',
                'available_quantity' => 70,
                'status' => 'active',
                'images' => [
                    'https://picsum.photos/600/800?random=111',
                    'https://picsum.photos/600/800?random=112',
                ],
                'attribute_option_ids' => [1,4]
            ],
            [
                'ar_name' => 'جاكيت رجالي رسمي',
                'en_name' => 'Men Blazer',
                'ar_description' => 'جاكيت رسمي للمناسبات',
                'en_description' => 'Formal blazer for occasions',
                'price' => 200.00,
                'category_id' => $category->id,
                'delivery_estimation_in_days' => 7,
                'stock_status' => 'in_stock',
                'available_quantity' => 25,
                'status' => 'active',
                'images' => [
                    'https://picsum.photos/600/800?random=113',
                    'https://picsum.photos/600/800?random=114',
                ],
                'attribute_option_ids' => [2,5]
            ],
            [
                'ar_name' => 'بنطال جينز نسائي',
                'en_name' => 'Women Jeans',
                'ar_description' => 'بنطال جينز عصري',
                'en_description' => 'Trendy women jeans',
                'price' => 90.00,
                'category_id' => $category->id,
                'delivery_estimation_in_days' => 3,
                'stock_status' => 'in_stock',
                'available_quantity' => 50,
                'status' => 'active',
                'images' => [
                    'https://picsum.photos/600/800?random=115',
                    'https://picsum.photos/600/800?random=116',
                ],
                'attribute_option_ids' => [6,7]
            ],
            [
                'ar_name' => 'تي شيرت أطفال',
                'en_name' => 'Kids T-Shirt',
                'ar_description' => 'تي شيرت قطن للأطفال',
                'en_description' => 'Cotton kids T-shirt',
                'price' => 20.00,
                'category_id' => $category->id,
                'delivery_estimation_in_days' => 2,
                'stock_status' => 'in_stock',
                'available_quantity' => 90,
                'status' => 'active',
                'images' => [
                    'https://picsum.photos/600/800?random=117',
                    'https://picsum.photos/600/800?random=118',
                ],
                'attribute_option_ids' => [4,7]
            ],
            [
                'ar_name' => 'فستان صيفي',
                'en_name' => 'Summer Dress',
                'ar_description' => 'فستان خفيف ومريح للصيف',
                'en_description' => 'Light and comfortable summer dress',
                'price' => 110.00,
                'category_id' => $category->id,
                'delivery_estimation_in_days' => 5,
                'stock_status' => 'in_stock',
                'available_quantity' => 45,
                'status' => 'active',
                'images' => [
                    'https://picsum.photos/600/800?random=119',
                    'https://picsum.photos/600/800?random=120',
                ],
                'attribute_option_ids' => [3,6]
            ],
        ];

        foreach ($products as $prod) {
            $product = Product::create([
                'ar_name' => $prod['ar_name'],
                'en_name' => $prod['ar_name'],
                'ar_description' => $prod['ar_description'],
                'en_description' => $prod['en_description'],
                'category_id' => $prod['category_id'],
                'vendor_id' => $vendor?->id,
                'currency_id' => $currency?->id,
                'price' => $prod['price'],
                'delivery_estimation_in_days' => $prod['delivery_estimation_in_days'],
                'stock_status' => $prod['stock_status'],
                'available_quantity' => $prod['available_quantity'],
                'status' => $prod['status'],
            ]);

            foreach ($prod['images'] as $imgUrl) {
                ProductAttachment::create([
                    'product_id' => $product->id,
                    'media_path' => $imgUrl,
                    'media_type' => 'image',
                    'file_extension' => null,
                ]);
            }

            foreach ($prod['attribute_option_ids'] as $optionId) {
                if (AttributeOption::find($optionId)) {
                    ProductAttributeOption::create([
                        'product_id' => $product->id,
                        'attribute_option_id' => $optionId,
                    ]);
                }
            }
        }
    }
}
