<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(PagesSeeder::class);
        $this->call(SettingSeeder::class);
        $this->call([ContinentSeeder::class]);
        $this->call([CountrySeeder::class]);
        $this->call(CurrencySeeder::class);
        $this->call(SliderSeeder::class);
        $this->call(CategorySeeder::class);
        $this->call(AttributeSeeder::class);
        $this->call(RoleSeeder::class);
        $this->call(CountryPhoneCodeSeeder::class);
        $this->call(VendorSeeder::class);
        $this->call(ProductSeeder::class);
    }
}
