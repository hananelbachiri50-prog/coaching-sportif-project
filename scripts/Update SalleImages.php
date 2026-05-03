<?php
/**
 * Laravel Script: Update Salle Images
 * 
 * Purpose: Update image paths for Cardio and Cross Training activities
 * 
 * Usage: php artisan tinker --execute="include 'scripts/Update_SalleImages.php';"
 */

use App\Models\Salle;

// Update Cross Training (Salle D)
$salleCross = Salle::where('nom', 'Salle D - Cross Training')->first();
if ($salleCross) {
    $salleCross->image = 'images/salles/avantages-small-group-training.jpg.avif';
    $salleCross->save();
    echo "✅ Cross Training: {$salleCross->image_url}\n";
}

// Update Cardio (Salle B)
$salleCardio = Salle::where('nom', 'Salle B - Cardio Zone')->first();
if ($salleCardio) {
    $salleCardio->image = 'images/salles/cardio.jpg';
    $salleCardio->save();
    echo "✅ Cardio Zone: {$salleCardio->image_url}\n";
}

echo "\nDone! Images are now accessible.\n";
