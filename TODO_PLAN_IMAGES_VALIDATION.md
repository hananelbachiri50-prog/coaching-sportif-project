# Plan: Fix Image Pathing & Session Validation

## Information Gathered

**Current State:**
- `SeanceCollective` model has NO direct image field - images come from related `Salle` model
- `Salle` model has `image` field in `$fillable`, but NO accessor to generate full URLs
- API returns `'image_url' => url($s->salle->image)` which works but relies on Laravel's `url()` helper
- **Root cause of 404**: Images are in `public/images/salles/` or `storage/app/public/`, but React frontend needs full absolute URLs
- React component has NO fallback/placeholder handling for missing images
- **Missing**: `is_validated` column in `seance_collectives` table for Manager approval

## Plan Details

### Step 1: Update Salle Model - Add `$appends` with `getImageUrlAttribute()`
**File:** `app/Models/Salle.php`
**Changes:**
- Add `protected $appends = ['image_url'];`
- Add `getImageUrlAttribute()` accessor to return full absolute URL
- Use `Storage` facade to check if file exists in storage/public or public/images

### Step 2: Update API Routes - Use Model Accessor
**File:** `routes/api.php`
**Changes:**
- Change `'image_url' => $s->salle->image ? url($s->salle->image) : null` to `'image_url' => $s->salle->image_url`
- This centralizes URL generation logic in the model

### Step 3: Create React ActivityImage Component with Fallback
**File:** `resources/js/components/ActivityImage.jsx`
**Changes:**
- New reusable component
- Handles base URL + shows placeholder if activity image missing
- Uses `onError` handler to swap to fallback image

### Step 4: Create Migration for `is_validated` Column
**File:** `database/migrations/2024_01_01_00_0010_add_is_validated_to_seance_collectives_table.php`
**Changes:**
- Add `is_validated` boolean column (default false)
- Manager can set this to true after validating a session

### Step 5: Update ManagerController for Validation Logic
**File:** `app/Http/Controllers/ManagerController.php`
**Changes:**
- Add `validateSeance()` method to set `is_validated = true`
- Update `pending()` to show only unvalidated sessions (`is_validated = false`)
- Update `index()` to filter by validation status

### Step 6: Create Storage Symbolic Link Command
**Command:** `php artisan storage:link`
**Note:** Run this to ensure `public/storage` → `storage/app/public` symlink exists

## Files to Edit/Create

1. `app/Models/Salle.php` - Add $appends and accessor
2. `routes/api.php` - Use model accessor
3. `resources/js/components/ActivityImage.jsx` - NEW component
4. `database/migrations/2024_01_01_00_0010_add_is_validated_to_seance_collectives_table.php` - NEW migration
5. `app/Http/Controllers/ManagerController.php` - Add validation logic

## Followup Steps

1. Run `php artisan storage:link` to create symlink
2. Run `php artisan migrate` to add is_validated column
3. Test image display in React with Cardio/Crossfit/Yoga sessions
4. Test Manager validation workflow
