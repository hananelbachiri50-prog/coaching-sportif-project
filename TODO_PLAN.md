 yes
 # Comprehensive Implementation Plan: Système de Coaching Sportif

## Information Gathered

### Current System Analysis:
- **Role System**: Uses custom `role` column in `users` table (manager/coach/client) - NOT Spatie
- **CheckRole Middleware**: Works correctly with `role:coach` parameter syntax
- **Routes**: Coach dashboard at `/coach/dashboard` - already correct
- **API Sessions**: `/api/sessions/collectives` filters by `statut = 'Confirmee'`
- **Capacity Logic**: Exists in ClientController, SeanceCollective model
- **Chat**: Already implemented in ChatController

### Issues Found:
1. Client registration bypasses Manager approval - NO access_code validation
2. No `access_code` column in users table
3. API image paths may use wrong `asset()` path
4. Duplicate controllers in root folder (`Controllers/`) causing confusion
5. Missing React components for CoachList and SessionBooking

---

## Plan

### Step 1: Database - Add access_code to users table
- Create migration: `2024_01_01_00_0009_add_access_code_to_users_table.php`
- Add `access_code` column (nullable, unique, 8-char code)

### Step 2: Update ManagerController - Generate access_code on client creation
- Modify `createClient()` to generate unique `access_code`
- Return code to Manager after creation

### Step 3: Update RegisterController - Validate access_code
- Add validation: client must provide valid unused access_code
- Mark code as used after successful registration

### Step 4: Create React Components
- **CoachList.jsx**: Display coaches with "Contacter" button
- **SessionBooking.jsx**: Booking with capacity check

### Step 5: Fix API Image Paths
- Fix `api.php` image_url to use correct `asset()` path

### Step 6: Fix API Sessions Filter
- Ensure only `statut = 'Confirmee'` sessions are returned

---

## Dependent Files to be Edited

1. `database/migrations/2024_01_01_00_0009_add_access_code_to_users_table.php` (NEW)
2. `app/Http/Controllers/ManagerController.php`
3. `app/Http/Controllers/RegisterController.php`
4. `routes/api.php`
5. `resources/js/components/CoachList.jsx` (NEW)
6. `resources/js/components/SessionBooking.jsx` (NEW)

## Follow-up Steps
1. Run `php artisan migrate` after creating migration
2. Test client registration with access_code
3. Test CoachList component in React frontend
4. Test SessionBooking capacity flow

---

## Confirmation Required

Please confirm this plan before I implement the changes.
