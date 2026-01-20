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
        // Usuario admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@portfolio.com',
            'password' => Hash::make('password123'),
        ]);

        // Categorías iniciales
        $categories = [
            ['name' => 'Residencial', 'slug' => 'residencial', 'order' => 1],
            ['name' => 'Comercial', 'slug' => 'comercial', 'order' => 2],
            ['name' => 'Interiorismo', 'slug' => 'interiorismo', 'order' => 3],
            ['name' => 'Corporativo', 'slug' => 'corporativo', 'order' => 4],
            ['name' => 'Paisajismo', 'slug' => 'paisajismo', 'order' => 5],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // About inicial
        About::create([
            'name' => 'Tu Nombre',
            'title' => 'Arquitecta',
            'bio' => 'Escribe aquí tu biografía profesional...',
            'bio_short' => 'Breve descripción para el home.',
            'email' => 'contacto@tuportfolio.com',
        ]);
    }
}