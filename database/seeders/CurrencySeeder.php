<?php

namespace Database\Seeders;

use App\Enums\StatusEnum;
use App\Models\Currency;
use App\Models\CurrencyRate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $currencies = [
            [
                'iso' => 'USD',
                'ar_name'     =>  'الدولار الأمريكي',
                'en_name'     =>  'US Dollar',
                'factor'   => 1,
                'status'   => StatusEnum::ACTIVE,
            ],
            [
                'iso' => 'SAR',
                'ar_name'     => 'الريال السعودي',
                'en_name'     => 'Saudi Riyal',
                'factor'   => 3.75,
                'status'   => StatusEnum::ACTIVE,
            ],
            [
                'iso' => 'EGP',
                'ar_name'     => 'الجنيه المصري',
                'en_name'     => 'Egyptian Pound',
                'factor'   => 49.00,
                'status'   => StatusEnum::ACTIVE,
            ],
            [
                'iso' => 'KWD',
                'ar_name'     => 'الجنيه المصري',
                'en_name'     => 'Kuwaiti Dinar',
                'factor'   => 0.31,
                'status'   => StatusEnum::ACTIVE,
            ],
        ];
        foreach ($currencies as $data) {
            $currency = Currency::updateOrCreate(
                ['iso' => $data['iso']],
                [
                    'ar_name' => $data['ar_name'],
                    'en_name' => $data['en_name'],
                    'status'  => $data['status'],
                ]
            );

            CurrencyRate::updateOrCreate(
                ['currency_id' => $currency->id],
                [
                    'change_factor' => $data['factor'],
                    'status'        => $data['status'],
                ]
            );
        }
    }
}
