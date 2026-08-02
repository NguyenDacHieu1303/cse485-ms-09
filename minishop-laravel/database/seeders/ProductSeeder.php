<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $catBanPhim = Category::where('name', 'Ban phim')->first()->id;
        $catChuot = Category::where('name', 'Chuot')->first()->id;
        $catManHinh = Category::where('name', 'Man hinh')->first()->id;

        $coreProducts = [
            ['category_id' => $catBanPhim, 'sku' => 'KB-01', 'name' => 'Keychron K2',    'price' => 1890000, 'qty' => 3],
            ['category_id' => $catBanPhim, 'sku' => 'KB-02', 'name' => 'Akko 3087',      'price' => 1290000, 'qty' => 5],
            ['category_id' => $catChuot,   'sku' => 'MS-01', 'name' => 'Logitech M331',  'price' => 290000,  'qty' => 10],
            ['category_id' => $catChuot,   'sku' => 'MS-02', 'name' => 'Razer Viper',    'price' => 990000,  'qty' => 4],
            ['category_id' => $catChuot,   'sku' => 'MS-03', 'name' => 'Xiaomi Silent',  'price' => 250000,  'qty' => 8],
            ['category_id' => $catManHinh, 'sku' => 'MN-01', 'name' => 'Dell 24 inch',   'price' => 3200000, 'qty' => 2],
            ['category_id' => $catManHinh, 'sku' => 'MN-02', 'name' => 'LG UltraFine',   'price' => 8500000, 'qty' => 1],
            ['category_id' => $catBanPhim, 'sku' => 'KB-03', 'name' => 'Leopold FC660M', 'price' => 2750000, 'qty' => 2],
        ];

        foreach ($coreProducts as $prod) {
            Product::create($prod);
        }

        $faker = Faker::create();
        $categoryIds = [$catBanPhim, $catChuot, $catManHinh];

        for ($i = 0; $i < 20; $i++) {
            Product::create([
                'category_id' => $faker->randomElement($categoryIds),
                'sku' => $faker->unique()->bothify('RDM-####-????'),
                'name' => $faker->words(4, true),
                'price' => $faker->numberBetween(100000, 9000000),
                'qty' => $faker->numberBetween(1, 15),
                'description' => $faker->sentence(),
            ]);
        }
    }
}