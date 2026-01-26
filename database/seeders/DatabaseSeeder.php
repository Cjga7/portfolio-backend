<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\About;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario admin - solo si no existe
        User::firstOrCreate(
            ['email' => 'admin@portfolio.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password123'),
            ]
        );

        // Categorías iniciales
        $categories = [
            ['name' => 'Residencial', 'slug' => 'residencial', 'order' => 1],
            ['name' => 'Comercial', 'slug' => 'comercial', 'order' => 2],
            ['name' => 'Interiorismo', 'slug' => 'interiorismo', 'order' => 3],
            ['name' => 'Corporativo', 'slug' => 'corporativo', 'order' => 4],
            ['name' => 'Paisajismo', 'slug' => 'paisajismo', 'order' => 5],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }

        // About inicial - solo si no existe
        if (About::count() === 0) {
            About::create([
                'name' => 'Tu Nombre',
                'title' => 'Arquitecta',
                'bio' => 'Escribe aquí tu biografía profesional...',
                'bio_short' => 'Breve descripción para el home.',
                'email' => 'contacto@tuportfolio.com',
            ]);
        }
    }
}