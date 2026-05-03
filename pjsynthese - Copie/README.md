# Fitness Management System - Implementation Guide

## Database Migrations
Run in order:
```bash
php artisan migrate
```

## Database Schema

### New Tables Created:
| Table | Purpose |
|-------|---------|
| `messages` | Client-Coach chat |
| `seance_personnels` | Private sessions |
| `users` (updated) | + photo, bio |
| `seance_collectives` (updated) | + capacite |

## Image Fix

1. Ensure `.env` has:
```env
FILESYSTEM_DISK=public
APP_URL=http://localhost:8000
```

2. Run:
```bash
php artisan storage:link
```

3. In views use:
```blade
<img src="{{ asset('storage/' . $image) }}" alt="...">
<img src="{{ asset('storage/' . $salle->image) }}" alt="...">
```

## API Routes (for React)

| Method | Endpoint | Description |
|--------|---------|-----------|
| GET | `/api/sessions/collectives` | List all collective sessions with availability |
| GET | `/api/sessions/personnels` | List available private sessions |
| POST | `/api/reservations/collective/{id}` | Reserve collective session |
| DELETE | `/api/reservations/collective/{id}` | Cancel collective reservation |
| POST | `/api/reservations/personnel/{id}` | Reserve private session |
| DELETE | `/api/reservations/personnel/{id}` | Cancel private reservation |
| GET | `/api/sessions/{id}/places` | Get real-time available places |
| GET | `/api/chat/{coachId}` | Get conversation |
| POST | `/api/chat/send` | Send message |
| GET | `/api/chat/unread` | Get unread count |

## Capacity Check Logic (FIXED)

```php
$maxPlaces = $seance->capacite ?? $seance->salle->capacite;
$currentParticipants = $seance->participants()->count();
$placesRestantes = $maxPlaces - $currentParticipants;

if ($placesRestantes <= 0) {
    return error('Salle complète.');
}
```

## Follow-up Commands
```bash
php artisan migrate
php artisan storage:link
php artisan serve
