<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // ສ້າງ user admin (ບໍ່ໃຊ້ role ຊ່ອນທີ່ຍັງບໍ່ມີ)
        User::create([
            'name' => 'Admin',
            'email' => 'admin@coffee.com',
            'password' => Hash::make('password123'),
            // ບໍ່ໃຊ້ 'role' ຊ່ອນທີ່ຍັງບໍ່ໄດ້ເພີ່ມ
        ]);

        // Categories
        $categories = [
            ['name' => 'ເຄື່ອງດື່ມຮ້ອນ', 'icon' => '☕'],
            ['name' => 'ເຄື່ອງດື່ມເຢັນ', 'icon' => '🧊'],
            ['name' => 'ຂະໜົມປັງ', 'icon' => '🥐'],
            ['name' => 'ຂະໜົມກັບ', 'icon' => '🍰'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Products
        $products = [
            // ເຄື່ອງດື່ມຮ້ອນ
            [
                'name' => 'ກາເຟລາວ',
                'description' => 'ກາເຟລາວແທ້ໆ',
                'price' => 15000,
                'category_id' => 1,
                'stock' => 100,
            ],
            [
                'name' => 'ກາເຟນົມ',
                'description' => 'ກາເຟນົມຮ້ອນ',
                'price' => 20000,
                'category_id' => 1,
                'stock' => 80,
            ],
            [
                'name' => 'ຊາເຫຼືອງ',
                'description' => 'ຊາລາວດີໆ',
                'price' => 10000,
                'category_id' => 1,
                'stock' => 120,
            ],
            // ເຄື່ອງດື່ມເຢັນ
            [
                'name' => 'ນ້ຳສົ້ມ',
                'description' => 'ນ້ຳສົ້ມເຢັນ',
                'price' => 12000,
                'category_id' => 2,
                'stock' => 50,
            ],
            [
                'name' => 'ນ້ຳໝາກນາວ',
                'description' => 'ນ້ຳໝາກນາວເຢັນ',
                'price' => 15000,
                'category_id' => 2,
                'stock' => 60,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
