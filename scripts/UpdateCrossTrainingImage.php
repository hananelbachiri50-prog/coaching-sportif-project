<?php
/**
 * Laravel Script: Update Cross Training Image
 * 
 * Purpose: Points the 'Cross Training' activity to the local .avif image file.
 * 
 * Usage: php artisan script scripts/UpdateCrossTrainingImage.php
 *   OR: php artisan tinker then paste the code
 * 
 * Image Path: public/images/salles/avantages-small-group-training.jpg.avif
 */

use App\Models\Salle;

// Solution 1: Direct Database Update
$salle = Salle::where('nom', 'Salle D - Cross Training')->first();

if ($salle) {
    $salle->image = 'avantages-small-group-training.jpg.avif';
    $salle->save();
    
    echo "✅ Updated: {$salle->nom}\n";
    echo "   Image URL: {$salle->image_url}\n";
} else {
    // Create if doesn't exist
    Salle::create([
        'nom' => 'Salle D - Cross Training',
        'capacite' => 25,
        'image' => 'avantages-small-group-training.jpg.avif',
    ]);
    echo "✅ Created: Salle D - Cross Training\n";
}

echo "\nImage is now accessible at: http://localhost/images/salles/avantages-small-group-training.jpg.avif\n";
