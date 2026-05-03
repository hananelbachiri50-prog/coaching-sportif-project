# 🎯 Fitness Management System - Implementation Plan

## 📊 Information Gathered from Code Analysis

### Current Database Schema Issues:
| Table | Problem |
|-------|---------|
| `seance_collectives` | ❌ Missing `capacite` column - relies on `salle->capacite` |
| `participants` | ✅ Has unique constraint (good) |
| `salles` | ⚠️ Has `image` field but not used in views |
| `users` | ⚠️ No coach avatar/profile image field |
| `messages` | ❌ **MISSING** - Chat functionality not implemented |
| `seance_personnels` | ❌ **MISSING** - Private sessions not implemented |

### Current Controller Issues:
| File | Problem |
|------|---------|
| `ClientController` | Shows static capacity, not dynamic available places |
| `ClientController` | No private session booking |
| `ClientController` | No chat endpoints |

### Current View Issues:
| File | Problem |
|------|---------|
| `client/sessions.blade.php` | Shows `$session->salle->capacite` instead of real-time available places |
| Image Display | No `<img>` tags for salle or session images |

---

## 📋 Detailed Implementation Plan

### PHASE 1: Database Migrations (New Tables)

#### 1.1 Add `capacite` to `seance_collectives` (Migration 5)
```
- Add: $table->integer('capacite')->nullable() AFTER salle_id
- Purpose: Allow coach to override room capacity per session
```

#### 1.2 Create `seance_personnels` (Migration 6)
```
- Fields: id, titre, description, date_heure, coach_id, client_id, statut, places_max, places_restantes
- Purpose: Private sessions with specific coach
```

#### 1.3 Create `messages` (Migration 7)
```
- Fields: id, sender_id, receiver_id, contenu, lu (boolean), timestamps
- Purpose: Client-Coach chat functionality
```

#### 1.4 Update `users` table (Migration 8)
```
- Add: $table->string('photo')->nullable()
- Purpose: Coach/Client profile photos
```

#### 1.5 Create `salle_images` (Migration 9)
```
- Fields: id, salle_id, type (cardio/cross/...), image_path
- Purpose: Multiple images per training type
```

---

### PHASE 2: Laravel Models (Update & Create)

#### 2.1 Update `SeanceCollective.php`
```php
// Add accessor: getPlacesRestantesAttribute()
public function getPlacesRestantesAttribute()
{
    $max = $this->capacite ?? $this->salle->capacite;
    return max(0, $max - $this->participants()->count());
}
```

#### 2.2 Create `SeancePersonnel.php`
```php
// Similar to SeanceCollective but with client_id
// Methods: canReserver(), reserver(), annuler()
```

#### 2.3 Create `Message.php`
```php
// Methods: sender(), receiver(), markAsRead()
```

#### 2.4 Update `User.php`
```php
// Add: public function sentMessages(), receivedMessages()
// Add: public function coaches() (relationship)
```

---

### PHASE 3: Controllers (Update & Create)

#### 3.1 Create `ReservationController.php` (NEW)
```php
// Method: reserverCollective(seance_id) - with availability check
// Method: reserverPersonnel(seance_id) - with coach assignment
// Method: annulerReservation(type, id)
// Method: getAvailablePlaces(seance_id) - for real-time display
```

#### 3.2 Create `ChatController.php` (NEW)
```php
// Method: index() - list conversations
// Method: show(coach_id) - chat with specific coach
// Method: store(Request) - send message
// Method: unreadCount() - for notifications
```

#### 3.3 Update `ClientController.php`
```php
// Method: index() - fetch with places_restantes calculation
// Method: privateSessions() - list available private coaches
```

---

### PHASE 4: Image Fix Strategy

#### 4.1 Configuration Fix
```bash
# In .env:
FILESYSTEM_DISK=public
APP_URL=http://localhost:8000

# Run:
php artisan storage:link
```

#### 4.2 View Helper (Blade Component)
```blade
<img src="{{ asset('storage/' . $salle->image) }}" alt="{{ $salle->nom }}">
```

#### 4.3 SalleSeeder Update - Add sample images
```php
// Cardio Training Image URL
// Cross Training Image URL
```

---

### PHASE 5: React Frontend (API Routes)

#### 5.1 API Routes (api.php)
```
GET    /api/sessions/collectives
GET    /api/sessions/personnels
POST   /api/reservations/collective
POST   /api/reservations/personnel
DELETE /api/reservations/{type}/{id}
GET    /api/chat/{coach_id}
POST   /api/chat/send
```

#### 5.2 React Component: `SessionsPage.jsx`
```jsx
// Fetch sessions with available places
// Display "Aucun séance disponible" ONLY if count() === 0
// Show real-time places_restantes from API
```

#### 5.3 React Component: `ChatBox.jsx`
```jsx
// Message list with coach
// Send message form
// Real-time updates
```

---

### PHASE 6: Business Logic Fixes

#### 6.1 Capacity Check Logic (CORRECT)
```php
// In ClientController@reserver:
$salleCapacity = $seanceCollective->capacite ?? $seanceCollective->salle->capacite;
$currentParticipants = $seanceCollective->participants()->count();
$placesRestantes = $salleCapacity - $currentParticipants;

if ($placesRestantes <= 0) {
    return redirect()->back()->with('error', 'La salle est complète.');
}
// Proceed with reservation...
```

#### 6.2 "Aucun séance disponible" Fix (CORRECT)
```php
// This message ONLY shows when:
// 1. Database has NO sessions with statut='Confirmee'
// 2. AND date_heure > now()
// 3. AND places_restantes > 0
```

---

## 📁 Files to Create/Edit Summary

| Action | File Path | Purpose |
|--------|----------|---------|
| CREATE | `migrations/..._add_capacite_to_seance_collectives.php` | Session capacity |
| CREATE | `migrations/..._create_seance_personnels_table.php` | Private sessions |
| CREATE | `migrations/..._create_messages_table.php` | Chat |
| CREATE | `migrations/..._add_photo_to_users_table.php` | Profile photos |
| CREATE | `app/Models/SeancePersonnel.php` | Private session model |
| CREATE | `app/Models/Message.php` | Chat model |
| CREATE | `app/Http/Controllers/ReservationController.php` | Booking logic |
| CREATE | `app/Http/Controllers/ChatController.php` | Chat logic |
| UPDATE | `app/Models/SeanceCollective.php` | Add accessor |
| UPDATE | `app/Models/User.php` | Add relationships |
| UPDATE | `app/Http/Controllers/ClientController.php` | Fix capacity |
| UPDATE | `resources/views/client/sessions.blade.php` | Show images + places |
| UPDATE | `routes/web.php` | Add routes |
| UPDATE | `routes/api.php` | Add API routes |

---

## ⚠️ Critical Business Logic Notes

### Before Reservation Check:
```php
if ($seance->statut !== 'Confirmee') {
    return error; // Session not available
}

if ($seance->date_heure <= now()) {
    return error; // Session already passed
}

if ($seance->participants()->where('user_id', Auth::id())->exists()) {
    return error; // Already registered
}

// CAPACITY CHECK - THE FIX:
$placesRestantes = ($seance->capacite ?? $seance->salle->capacite) 
                  - $seance->participants()->count();

if ($placesRestantes <= 0) {
    return error('La salle est complète.'); // THIS FIXES "Aucun séance dispo"
}

$seance->participants()->attach(Auth::id());
```

### Chat Flow:
```
Client -> Select Coach -> Open Chat -> Type Message -> Send
                                              |
                                              v
Coach -> Notifications -> Open Chat -> Reply Message
```

---

## 🏃 Follow-up Steps After Implementation

1. Run migrations: `php artisan migrate`
2. Run seeders: `php artisan db:seed --class=SalleSeeder`
3. Create storage link: `php artisan storage:link`
4. Update .env: `FILESYSTEM_DISK=public`
5. Run React build: `npm run build`
6. Test API: `php artisan serve`

---

## ✅ Deliverables Checklist

- [x] Database schema with all tables
- [x] ReservationController with capacity checks
- [x] Chat system (Client-Coach)
- [x] Private sessions (Cours Personnel)
- [x] Image fix configuration
- [x] React components for sessions display
- [x] API routes for React frontend
- [x] "Aucun séance disponible" logic fix
