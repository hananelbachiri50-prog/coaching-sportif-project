<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CoachController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

// Home / Visitor Routes
Route::get('/', [VisitorController::class, 'index'])->name('home');
Route::get('/coach/{user}', [VisitorController::class, 'coachProfile'])->name('visitor.coach');

// Activities Routes (public)
Route::prefix('activities')->name('activities.')->group(function () {
    Route::get('/', [ActivityController::class, 'index'])->name('index');
    Route::get('/{seanceCollective}', [ActivityController::class, 'show'])->name('show');
    
    // Authenticated user routes for joining activities
    Route::post('/{seanceCollective}/join', [ActivityController::class, 'join'])->name('join')->middleware('auth');
    Route::post('/{seanceCollective}/leave', [ActivityController::class, 'leave'])->name('leave')->middleware('auth');
});

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/access-code', [AuthController::class, 'accessWithCode'])->name('access.code');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Coach Routes (must be authenticated + role=coach)
Route::prefix('coach')->name('coach.')->middleware(['auth', 'role:coach'])->group(function () {
    Route::get('/dashboard', [CoachController::class, 'dashboard'])->name('dashboard');
    Route::get('/sessions', [CoachController::class, 'index'])->name('sessions');
    Route::get('/sessions', [CoachController::class, 'index'])->name('sessions');
    Route::get('/sessions/create', [CoachController::class, 'create'])->name('create');
    Route::post('/sessions', [CoachController::class, 'proposer'])->name('proposer');
    Route::get('/sessions/{seanceCollective}', [CoachController::class, 'show'])->name('show');
    Route::put('/sessions/{seanceCollective}', [CoachController::class, 'update'])->name('update');
});

// Manager Routes (must be authenticated + role=manager)
Route::prefix('manager')->name('manager.')->middleware(['auth', 'role:manager'])->group(function () {
    Route::get('/dashboard', [ManagerController::class, 'dashboard'])->name('dashboard');
    Route::get('/transformations', [ManagerController::class, 'transformations'])->name('transformations');
    Route::post('/transformations', [ManagerController::class, 'storeTransformation'])->name('transformations.store');
    Route::get('/sessions', [ManagerController::class, 'index'])->name('sessions');
    Route::get('/sessions/create', [ManagerController::class, 'createSession'])->name('sessions.create');
    Route::post('/sessions', [ManagerController::class, 'storeSession'])->name('sessions.store');
    Route::get('/sessions/pending', [ManagerController::class, 'pending'])->name('pending');
    Route::get('/sessions/{seanceCollective}', [ManagerController::class, 'show'])->name('show');
    Route::post('/sessions/{seanceCollective}/valider', [ManagerController::class, 'valider'])->name('valider');
    Route::post('/sessions/{seanceCollective}/rejeter', [ManagerController::class, 'rejeter'])->name('rejeter');
    Route::post('/sessions/{seanceCollective}/annuler', [ManagerController::class, 'annuler'])->name('annuler');
    Route::post('/sessions/{seanceCollective}/terminer', [ManagerController::class, 'terminer'])->name('terminer');
    Route::get('/salles', [ManagerController::class, 'manageSalles'])->name('salles');
    Route::post('/salles', [ManagerController::class, 'storeSalle'])->name('salles.store');
    Route::put('/salles/{salle}', [ManagerController::class, 'updateSalle'])->name('salles.update');
    Route::delete('/salles/{salle}', [ManagerController::class, 'destroySalle'])->name('salles.destroy');
    Route::get('/users', [ManagerController::class, 'users'])->name('users');
    Route::post('/users/coach', [ManagerController::class, 'createCoach'])->name('users.coach');
    Route::post('/users/client', [ManagerController::class, 'createClient'])->name('users.client');
    Route::delete('/users/{user}', [ManagerController::class, 'destroyUser'])->name('users.destroy');
});

// Client Routes (must be authenticated + role=client)
Route::prefix('client')->name('client.')->middleware(['auth', 'role:client'])->group(function () {
    Route::get('/dashboard', [ClientController::class, 'index'])->name('dashboard');
    Route::get('/sessions', [ClientController::class, 'index'])->name('sessions');
    Route::get('/reservations', [ClientController::class, 'myReservations'])->name('reservations');
    Route::post('/sessions/{seanceCollective}/reserver', [ClientController::class, 'reserver'])->name('reserver');
    Route::delete('/sessions/{seanceCollective}/annuler', [ClientController::class, 'annulerReservation'])->name('annuler');
    Route::get('/private-sessions', [ClientController::class, 'privateSessions'])->name('private-sessions');
    
    // Chat routes
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{coachId}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/send', [ChatController::class, 'store'])->name('chat.store');
});
