<?php

/**
 * Laravel Tinker Script: Update Activity Images to External URLs
 * 
 * This script updates the image column for Cardio Training and Cross Training activities
 * to use high-quality external URLs from Unsplash.
 * 
 * Usage:
 * 1. Run: php artisan tinker
 * 2. Copy and paste the content below, OR
 * 3. Create a Artisan command and execute this via Tinker
 */

use App\Models\Salle;

// Define the new external image URLs
$cardioImageUrl = 'https://images.unsplash.com/photo-1518611012118-696072aa579a?q=80&w=1000&auto=format&fit=crop';
$crossTrainingImageUrl = 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=1000&auto=format&fit=crop';

// Find and update Cardio Training (using 'Cardio' in the name)
$cardioSalle = Salle::where('nom', 'like', '%Cardio%')->first();
if ($cardioSalle) {
    $cardioSalle->image = $cardioImageUrl;
    $cardioSalle->save();
    echo "Updated Cardio Training image: " . $cardioSalle->nom . "\n";
    echo "New URL: " . $cardioSalle->image . "\n";
} else {
    echo "Cardio Training record not found!\n";
}

// Find and update Cross Training (using 'Cross' in the name)
$crossSalle = Salle::where('nom', 'like', '%Cross%')->first();
if ($crossSalle) {
    $crossSalle->image = $crossTrainingImageUrl;
    $crossSalle->save();
    echo "Updated Cross Training image: " . $crossSalle->nom . "\n";
    echo "New URL: " . $crossSalle->image . "\n";
} else {
    echo "Cross Training record not found!\n";
}

// Verify the accessor returns URLs correctly
echo "\n--- Verification ---\n";
$salles = Salle::all();
foreach ($salles as $salle) {
    echo $salle->nom . " -> image_url: " . $salle->image_url . "\n";
}

echo "\nDone! Images updated successfully.\n";
