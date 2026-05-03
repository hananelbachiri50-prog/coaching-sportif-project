# Image Fix Plan - Cross Training Activity

## Information Gathered

### Current State Analysis:
1. **Image File**: `public/images/salles/avantages-small-group-training.jpg.avif` exists
2. **Database**: `salles` table has an `image` column storing relative paths
3. **Salle Model**: Uses `storage/activities/` path but file is in `public/images/salles/`
4. **ActivityImage.jsx**: Has fallback handling but needs .avif extension support

### Root Cause of 404:
- The `Salle::getImageUrlAttribute()` returns `asset('storage/activities/' . $filename)` 
- This resolves to `/storage/activities/avantages-small-group-training.jpg.avif` 
- But the actual file is at `/images/salles/avantages-small-group-training.jpg.avif`

---

## Plan

### Step 1: Fix Salle Model Path Resolution
- Update `app/Models/Salle.php` to use correct path `public/images/salles/`
- Modify `getImageUrlAttribute()` to return `asset('images/salles/' . $filename)`

### Step 2: Create Laravel Seeder Script  
- Create/update `database/seeders/SalleSeeder.php` to point Cross Training to local file
- Path: `photo salle/avantages-small-group-training.jpg.avif` → stores as `avantages-small-group-training.jpg.avif`

### Step 3: Update ActivityImage.jsx for .avif Support
- Extend the component to handle .avif MIME types
- Ensure fallback to CDN if local file 404s
- Add CDN fallback URL for Cross Training

### Step 4: MIME Type Configuration
- Document required web server / Laravel config for .avif support

---

## Files to Edit:
1. `app/Models/Salle.php` - Fix path resolution
2. `database/seeders/SalleSeeder.php` - Update image path
3. `resources/js/components/ActivityImage.jsx` - Add .avif handling + fallback

---

## Followup Steps:
1. Run seeder: `php artisan db:seed --class=SalleSeeder`
2. Clear cache: `php artisan cache:clear`
3. Build assets: `npm run build`
4. Test the image loads in browser
