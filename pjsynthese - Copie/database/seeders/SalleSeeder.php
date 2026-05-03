<?php

namespace Database\Seeders;

use App\Models\Salle;
use Illuminate\Database\Seeder;

class SalleSeeder extends Seeder
{
    public function run(): void
    {
        Salle::create([
            'nom' => 'Salle A - Fitness Center',
            'capacite' => 20,
            'image' => 'https://images.unsplash.com/photo-1534438327276-14e570593f33?w=400&h=300&fit=',
        ]);

Salle::create([
            'nom' => 'Salle B - Cardio Zone',
            'capacite' => 15,
            'image' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=1000&auto=format&fit=crop',
        ]);

        Salle::create([
            'nom' => 'Salle C - Yoga Studio',
            'capacite' => 10,
            'image' => 'https://images.unsplash.com/photo-1545205597-3d9d02c29f77?w=400&h=300&fit=',
        ]);

        Salle::create([
            'nom' => 'Salle Principale - Multi-sport',
            'capacite' => 30,
            'image' => 'https://images.unsplash.com/photo-1534438327276-14e570593f33?w=400&h=300&fit=',
        ]);

Salle::create([
            'nom' => 'Salle D - Cross Training',
            'capacite' => 25,
            // Use local .avif image file for Cross Training
            'image' => 'avantages-small-group-training.jpg.avif',
        ]);
    }
}
