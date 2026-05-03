<?php
namespace App\Http\Controllers;
use App\Models\SeanceCollective;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class ClientController extends Controller
{    
    public function index()
    {
        // FIXED: Get sessions with dynamic places_remaining calculation
        $sessions = SeanceCollective::where('statut', 'Confirmee')
                        ->where('date_heure', '>', now())
                        ->with(['coach', 'salle', 'participants'])
                        ->orderBy('date_heure', 'asc')
                        ->get()
                        ->filter(function ($s) {
                            // Only show sessions with available places
                            $maxPlaces = $s->capacite ?? $s->salle->capacite;
                            $inscrits = $s->participants()->count();
                            return ($maxPlaces - $inscrits) > 0;
                        });
        return view('client.sessions', compact('sessions'));
    }
    
    public function myReservations()
    {
        $reservations = Auth::user()->participations()
                        ->whereNotIn('statut', ['Refusee', 'Annulee'])
                        ->with(['coach', 'salle'])
                        ->orderBy('date_heure', 'asc')
                        ->get();
        return view('client.reservations', compact('reservations'));
    }
    
    public function reserver(SeanceCollective $seanceCollective)
    {
        // 1. Check session status
        if ($seanceCollective->statut !== 'Confirmee') {
            return redirect()->route('client.sessions')->with('error', 'Session non disponible.');
        }
        // 2. Check date
        if ($seanceCollective->date_heure <= now()) {
            return redirect()->route('client.sessions')->with('error', 'Session déjà passée.');
        }
        // 3. Check already registered
        if ($seanceCollective->participants()->where('user_ id', Auth::id())->exists()) {
            return redirect()->route('client.sessions')->with('error', 'Déjà inscrit.');
        }
        // 4. CAPACITY CHECK - THE FIX
        $maxPlaces = $seanceCollective->capacite ?? $seanceCollective->salle->capacite;
        $currentParticipants = $seanceCollective->participants()->count();
        $placesRestantes = $maxPlaces - $currentParticipants;
        if ($placesRestantes <= 0) {
            return redirect()->route('client.sessions')->with('error', 'La salle est complète. Aucune place disponible.');
        }
        // 5. Register
        $seanceCollective->participants()->attach(Auth::id());
        return redirect()->route('client.sessions')->with('success', 'Réservation confirmée!');
    }
    
    public function annulerReservation(SeanceCollective $seanceCollective)
    {
        if (!$seanceCollective->participants()->where('user_id', Auth::id())->exists()) {
            return redirect()->route('client.reservations')->with('error', 'Non inscrit.');
        }
        $seanceCollective->participants()->detach(Auth::id());
        return redirect()->route('client.reservations')->with('success', 'Réservation annulée!');
    }
    
    // NEW: Private sessions
    public function privateSessions()
    {
        $coaches = \App\Models\User::where('role', 'coach')->get();
        return view('client.private-sessions', compact('coaches'));
    }
}
