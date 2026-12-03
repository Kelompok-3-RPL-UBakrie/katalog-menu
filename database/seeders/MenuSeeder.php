<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            [
                'name' => 'Mie Gacoan Lv 1 - 4',
                'category' => 'Mie',
                'badge' => '🔥 Paling Diminati',
                'tags' => ['Pedas Manis', 'Pangsit Goreng', 'Taburan Ayam', 'Halal'],
                'price' => 11000,
                'status' => 'Ready',
                'description' => 'Mie pedas manis legendaris dengan bumbu rahasia, taburan ayam cincang gurih, dan pangsit goreng renyah.',
                'image' => 'https://images.unsplash.com/photo-1612929633738-8fe44f7ec841?auto=format&fit=crop&w=600&q=80',
                'gofood_url' => 'https://gofood.co.id',
                'grabfood_url' => 'https://food.grab.com',
                'shopeefood_url' => 'https://shopee.co.id',
            ],
            [
                'name' => 'Mie Hompimpa Lv 1 - 4',
                'category' => 'Mie',
                'badge' => '⭐ Top Seller',
                'tags' => ['Pedas Asin', 'Gurih', 'Pangsit Goreng', 'Best Choice'],
                'price' => 11000,
                'status' => 'Ready',
                'description' => 'Varian mie pedas asin gurih tanpa kecap dengan sensasi pedas nendang dan topping ayam melimpah.',
                'image' => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?auto=format&fit=crop&w=600&q=80',
                'gofood_url' => 'https://gofood.co.id',
                'grabfood_url' => 'https://food.grab.com',
                'shopeefood_url' => 'https://shopee.co.id',
            ],
            [
                'name' => 'Udang Rambutan',
                'category' => 'Dimsum',
                'badge' => '✨ Favorit',
                'tags' => ['Udang Asli', 'Crispy Diluar', 'Lembut Didalam', '3 Pcs'],
                'price' => 10000,
                'status' => 'Ready',
                'description' => 'Bola daging udang cincang dibalut kulit pangsit iris renyah yang digoreng keemasan.',
                'image' => 'https://images.unsplash.com/photo-1496116218417-1a781b1c416c?auto=format&fit=crop&w=600&q=80',
                'gofood_url' => 'https://gofood.co.id',
                'grabfood_url' => 'https://food.grab.com',
                'shopeefood_url' => 'https://shopee.co.id',
            ],
            [
                'name' => 'Es Gobak Sodor',
                'category' => 'Minuman',
                'badge' => '❄️ Segar',
                'tags' => ['Buah Segar', 'Cincau', 'Susu', 'Porsi Jumbo'],
                'price' => 10000,
                'status' => 'Ready',
                'description' => 'Minuman segar perpaduan potongan buah tropis, jelly, cincau, dan sirup manis penghilang pedas.',
                'image' => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=600&q=80',
                'gofood_url' => 'https://gofood.co.id',
                'grabfood_url' => 'https://food.grab.com',
                'shopeefood_url' => 'https://shopee.co.id',
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}