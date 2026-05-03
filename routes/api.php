<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ChatController;

/*
|--------------------------------------------------------------------------
| API Routes (for React Frontend)
|--------------------------------------------------------------------------
*/
Route::get('/sessions/collectives', function () {
    return \App\Models\SeanceCollective::where('statut', 'Confirmee')
        ->where('date_heure', '>', now())
        ->with(['coach', 'salle', 'participants'])
        ->orderBy('date_heure', 'asc')
        ->get()
        ->map(fn($s) => [
            'id' => $s->id,
            'titre' => $s->titre,
            'date_heure' => $s->date_heure,
            'coach' => $s->coach->nom,
            'coach_id' => $s->coach->id,
            'salle' => $s->salle->nom,
            'places_totales' => $s->capacite ?? $s->salle->capacite,
            'places_inscrits' => $s->participants()->count(),
            'places_restantes' => $s->places_restantes,
            'est_complet' => $s->places_restantes <= 0,
'image_url' => $s->salle->image_url, // Uses Salle model's $appends accessor
        ]);
});

Route::get('/sessions/personnels', function () {
    return \App\Models\SeancePersonnel::where('statut', 'Confirmee')
        ->where('date_heure', '>', now())
        ->whereNull('client_id')
        ->with(['coach'])
        ->orderBy('date_heure', 'asc')
        ->get();
});

// Reservation API Routes
Route::post('/reservations/collective/{id}', [ReservationController::class, 'reserverCollective']);
Route::delete('/reservations/collective/{id}', [ReservationController::class, 'annulerCollective']);
Route::post('/reservations/personnel/{id}', [ReservationController::class, 'reserverPersonnel']);
Route::delete('/reservations/personnel/{id}', [ReservationController::class, 'annulerPersonnel']);
Route::get('/sessions/{id}/places', [ReservationController::class, 'getAvailablePlaces']);

// Chat API Routes
Route::get('/chat/coaches', [ChatController::class, 'index']);
Route::get('/chat/{coachId}', [ChatController::class, 'show']);
Route::post('/chat/send', [ChatController::class, 'store']);
Route::get('/chat/unread', [ChatController::class, 'unreadCount']);
