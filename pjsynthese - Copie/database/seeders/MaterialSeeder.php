<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\Salle;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing salles
        $salleFitness = Salle::where('nom', 'like', '%Fitness%')->first();
        $salleCardio = Salle::where('nom', 'like', '%Cardio%')->first();
        $salleYoga = Salle::where('nom', 'like', '%Yoga%')->first();
        $sallePrincipal = Salle::where('nom', 'like', '%Principal%')->first();

        // Equipment for Fitness Room
        if ($salleFitness) {
            $this->createMaterial($salleFitness, 'Haltères', 'bon', 10, 'https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?w=200&h=150&fit=crop');
            $this->createMaterial($salleFitness, 'Barreszes', 'bon', 5, 'https://images.unsplash.com/photo-1534438327276-14e0370f3f33?w=200&h=150&fit=crop');
            $this->createMaterial($salleFitness, 'Banc de musculation', 'bon', 2, 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=200&h=150&fit=crop');
        }

        // Equipment for Cardio Room
        if ($salleCardio) {
            $this->createMaterial($salleCardio, 'Vélo elliptique', 'neuf', 4, 'https://images.unsplash.com/photo-1571902943202-507ec2618e8f?w=200&h=150&fit=crop');
            $this->createMaterial($salleCardio, 'Rameur', 'bon', 3, 'https://images.unsplash.com/photo-1534258936925-c48947b6ff82?w=200&h=150&fit=crop');
            $this->createMaterial($salleCardio, 'Tap', 'bon', 5, 'https://images.unsplash.com/photo-1534438327276-14e0370f3f33?w=200&h=150&fit=crop');
        }

        // Equipment for Yoga Room
        if ($salleYoga) {
            $this->createMaterial($salleYoga, 'Tapis de yoga', 'neuf', 15, 'https://images.unsplash.com/photo-1545205597-3d9d02c29597?w=200&h=150&fit=crop');
            $this->createMaterial($salleYoga, 'Briques yoga', 'bon', 10, 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=200&h=150&fit=crop');
            $this->createMaterial($salleYoga, 'Bolster', 'neuf', 5, 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=200&h=150&fit=crop');
        }

        // Equipment for Main Room
        if ($sallePrincipal) {
            $this->createMaterial($sallePrincipal, 'Presse', 'bon', 2, 'https://images.unsplash.com/photo-1571019614242-c5c5e9f9ac3c?w=200&h=150&fit=crop');
            $this->createMaterial($sallePrincipal, 'Cable machine', 'neuf', 1, 'https://images.unsplash.com/photo-1581009146145-b5ef050c149e?w=200&h=150&fit=crop');
            $this->createMaterial($sallePrincipal, 'Boites boxing', 'bon', 6, 'https://images.unsplash.com/photo-1567013127542-490d757e51fc?w=200&h=150&fit=crop');
            $this->createMaterial($sallePrincipal, 'Sacs de frappe', 'abime', 3, 'https://images.unsplash.com/photo-1599058945522-28d584b6f0ff?w=200&h=150&fit=crop');
        }
    }

    private function createMaterial($salle, $nom, $etat, $quantite, $image)
    {
        Material::create([
            'nom' => $nom,
            'etat' => $etat,
            'quantite' => $quantite,
            'salle_id' => $salle->id,
            'image' => $image,
        ]);
    }
}
