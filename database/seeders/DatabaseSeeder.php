<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Admin User
        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@kasira.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Kasir 1',
            'email'    => 'kasir@kasira.com',
            'password' => Hash::make('password'),
            'role'     => 'cashier',
        ]);

        // Seed Categories
        $categories = [
            ['name' => 'Makanan', 'description' => 'Produk makanan & snack'],
            ['name' => 'Minuman', 'description' => 'Produk minuman & jus'],
            ['name' => 'Elektronik', 'description' => 'Aksesoris elektronik'],
            ['name' => 'Pakaian', 'description' => 'Baju, celana, dan aksesoris'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Seed Products
        $products = [
            ['category_id' => 1, 'name' => 'Indomie Goreng', 'price' => 3500, 'stock' => 100],
            ['category_id' => 1, 'name' => 'Chitato Keju', 'price' => 8000, 'stock' => 50],
            ['category_id' => 1, 'name' => 'Oreo Original', 'price' => 5000, 'stock' => 75],
            ['category_id' => 2, 'name' => 'Aqua 600ml', 'price' => 4000, 'stock' => 200],
            ['category_id' => 2, 'name' => 'Teh Botol Sosro', 'price' => 5000, 'stock' => 150],
            ['category_id' => 2, 'name' => 'Fanta Strawberry', 'price' => 6000, 'stock' => 80],
            ['category_id' => 3, 'name' => 'Kabel Data USB-C', 'price' => 25000, 'stock' => 30],
            ['category_id' => 3, 'name' => 'Earphone Basic', 'price' => 35000, 'stock' => 20],
            ['category_id' => 4, 'name' => 'Kaos Polos Putih', 'price' => 50000, 'stock' => 40],
            ['category_id' => 4, 'name' => 'Topi Baseball', 'price' => 75000, 'stock' => 25],
        ];

        foreach ($products as $prod) {
            Product::create($prod);
        }
    }
}
