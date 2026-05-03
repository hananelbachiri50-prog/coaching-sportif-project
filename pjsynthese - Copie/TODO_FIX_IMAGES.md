# TODO: Fix Broken Images for Cardio Training & Cross Training

## Tasks:
- [x] 1. Analyze codebase to understand image flow
- [x] 2. Fix Salle Model accessor for proper image URL
- [x] 3. Update Salle Seeder with valid Unsplash URLs
- [x] 4. Enhance React ActivityImage component fallback
- [x] 5. Run storage:link command

## Completed Fixes:
- ✅ Fixed Salle.php: getImageUrlAttribute() now uses asset('images/salles/' . $filename)
- ✅ Updated Cardio Zone (Salle B) to valid Unsplash URL
- ✅ Updated Cross Training (Salle D) to use local .avif file  
- ✅ Updated React ActivityImage.jsx with fitness-themed fallback SVG
- ✅ Updated SessionBooking.jsx with onError fallback handler
- ✅ Added CDN fallback for Cross Training (.avif files)
- ✅ Created script: scripts/UpdateCrossTrainingImage.php

## Next Steps:
- Build assets: `npm run build`
- Run: `php artisan migrate:fresh --seed` to refresh database
