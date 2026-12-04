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
        // 1. Akun Kasir Default
        User::create([
            'name' => 'Kasir Utama',
            'email' => 'kasir@cafe.com',
            'password' => Hash::make('password'),
        ]);

        // 2. Kategori Menu
        $coffee = Category::create(['name' => 'Signature Coffee']);
        $nonCoffee = Category::create(['name' => 'Non-Coffee']);
        $snack = Category::create(['name' => 'Pastry & Snack']);

        // 3. Produk Menu Kafe Awal
        $products = [
            ['category_id' => $coffee->id, 'name' => 'Kopi Susu Gula Aren', 'price' => 18000, 'stock' => 25, 'image' => 'https://i.pinimg.com/736x/b0/f2/1e/b0f21e274908aa00dd62f52e10631f4d.jpg'],
            ['category_id' => $coffee->id, 'name' => 'Iced Americano', 'price' => 15000, 'stock' => 30, 'image' => 'https://i.pinimg.com/1200x/bc/0c/ff/bc0cffc8b21c24b4b571e98b9ab5da12.jpg'],
            ['category_id' => $coffee->id, 'name' => 'Caramel Macchiato', 'price' => 24000, 'stock' => 15, 'image' => 'https://i.pinimg.com/1200x/e3/ee/39/e3ee39a113856c5aba5bdaf749c020e7.jpg'],
            ['category_id' => $nonCoffee->id, 'name' => 'Taro Latte', 'price' => 22000, 'stock' => 20, 'image' => 'https://i.pinimg.com/1200x/98/f5/4f/98f54f354867735b09572c9171f2cf5c.jpg'],
            ['category_id' => $nonCoffee->id, 'name' => 'Red Velvet Ice', 'price' => 21000, 'stock' => 18, 'image' => 'https://i.pinimg.com/736x/75/f9/c4/75f9c481304d9f09a1b2ae62ce9c57a2.jpg'],
            ['category_id' => $snack->id, 'name' => 'Salt Bread', 'price' => 16000, 'stock' => 12, 'image' => 'https://i.pinimg.com/1200x/53/c3/5e/53c35e4ee49de7a5905edd22e331f880.jpg'],
            ['category_id' => $snack->id, 'name' => 'French Fries', 'price' => 15000, 'stock' => 20, 'image' => 'https://i.pinimg.com/736x/b8/82/82/b8828297b83e5f0a97214f1b4bbe8290.jpg'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}