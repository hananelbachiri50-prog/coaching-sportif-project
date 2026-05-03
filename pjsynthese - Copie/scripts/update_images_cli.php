<?php

/**
 * Standalone script to update Salle (Activity) images to external URLs
 * Run: php scripts/update_images_cli.php
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Define the new external image URLs
$cardioImageUrl = 'https://images.unsplash.com/photo-1518611012118-696072aa579a?q=80&w=1000&auto=format&fit=crop';
$crossTrainingImageUrl = 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=1000&auto=format&fit=crop';

use App\Models\Salle;

echo "=== Updating Salle Images to External URLs ===\n\n";

// Find and update Cardio Training (using 'Cardio' in the name)
$cardio = Salle::where('nom', 'like', '%Cardio%')->first();
if ($cardio) {
    $cardio->image = $cardioImageUrl;
    $cardio->save();
    echo "✓ Updated Cardio Training\n";
    echo "  Name: " . $cardio->nom . "\n";
    echo "  New Image URL: " . $cardio->image . "\n";
    echo "  Image URL (accessor): " . $cardio->image_url . "\n\n";
} else {
    echo "✗ Cardio Training record not found!\n\n";
}

// Find and update Cross Training (using 'Cross' in the name)
$cross = Salle::where('nom', 'like', '%Cross%')->first();
if ($cross) {
    $cross->image = $crossTrainingImageUrl;
    $cross->save();
    echo "✓ Updated Cross Training\n";
    echo "  Name: " . $cross->nom . "\n";
    echo "  New Image URL: " . $cross->image . "\n";
    echo "  Image URL (accessor): " . $cross->image_url . "\n\n";
} else {
    echo "✗ Cross Training record not found!\n\n";
}

echo "=== Verification ===\n";
$salles = Salle::all();
foreach ($salles as $salle) {
    echo $salle->nom . " -> image_url: " . $salle->image_url . "\n";
}

echo "\nDone! Images updated successfully.\n";
