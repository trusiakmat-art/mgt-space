<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. TWORZENIE UŻYTKOWNIKÓW TESTOWYCH (Trzy poziomy uprawnień)
        
        // Administrator
        User::updateOrCreate(
            ['email' => 'admin@mgt.space'],
            [
                'name' => 'Mateusz Admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // Moderator
        User::updateOrCreate(
            ['email' => 'moderator@mgt.space'],
            [
                'name' => 'Jan Moderator',
                'password' => Hash::make('moderator123'),
                'role' => 'moderator',
            ]
        );

        // Klient / Uczeń
        User::updateOrCreate(
            ['email' => 'client@mgt.space'],
            [
                'name' => 'Kamil Klient',
                'password' => Hash::make('client123'),
                'role' => 'client',
            ]
        );

        // 2. TWORZENIE PRZYKŁADOWYCH PRODUKTÓW 3D ("mgt space")
        
        $products = [
            [
                'name' => 'Figurka Kolekcjonerska Dragon 3D',
                'description' => 'Szczegółowa, ruchoma figurka smoka wydrukowana z wysokiej jakości filamentu PLA Silk. Idealna na biurko każdego gracza.',
                'price' => 89.99,
                'image_path' => 'products/dragon.jpg',
                'stock' => 15,
            ],
            [
                'name' => 'Modułowy Organizer na Biurko',
                'description' => 'Wytrzymały organizer na kable, długopisy i pendrive\'y, wydrukowany z odpornego na temperaturę i zarysowania materiału PETG.',
                'price' => 45.00,
                'image_path' => 'products/organizer.jpg',
                'stock' => 30,
            ],
            [
                'name' => 'Elastyczny Odbojnik / Bumper TPU',
                'description' => 'Gumowy, elastyczny odbój ochronny wydrukowany z elastycznego filamentu TPU. Doskonale amortyzuje uderzenia.',
                'price' => 19.99,
                'image_path' => 'products/bumper.jpg',
                'stock' => 50,
            ],
            [
                'name' => 'Stojak na Słuchawki ROG Style',
                'description' => 'Stylowy, minimalistyczny stojak na słuchawki nagłowne. Konstrukcja wzmocniona, stabilna podstawa.',
                'price' => 59.90,
                'image_path' => 'products/stand.jpg',
                'stock' => 10,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                $product
            );
        }
    }
}