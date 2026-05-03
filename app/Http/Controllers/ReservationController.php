<?php
namespace App\Http\Controllers;
use App\models\SeanceCollective;
use App\models\SeancePersonnel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class ReservationController extends Controller
{
    public function reserverCollective(SeanceCollective $seanceCollective)
    {
        if ($seanceCollective->statut !== 'Confirmee') {
            return response()->json(['error' => 'Session non confirmée.'], 400);
        }
        if ($seanceCollective->date_heure <= now()) {
            return response()->json(['error' => 'Session déjà passée.'], 400);
        }
        if ($seanceCollective->participants()->where('user_id', Auth::id())->exists()) {
            return response()->json(['error' => 'Déjà inscrit.'], 400);
        }
        // FIX: Dynamic capacity check
        $maxPlaces = $seanceCollective->capacite ?? $seanceCollective->salle->capacite;
        $currentParticipants = $seanceCollective->participants()->count();
        $placesRestantes = $maxPlaces - $currentParticipants;
        if ($placesRestantes <= 0) {
            return response()->json(['error' => 'Salle complète.'], 400);
        }
        $seanceCollective->participants()->attach(Auth::id());
        return response()->json([
            'success' => true,
            'message' => 'Réservation confirmée!',
            'places_restantes' => $placesRestantes - 1
        ]);
    }
    public function reserverPersonnel(Request $request, $seancePersonnelId)
    {
        $seance = SeancePersonnel::findOrFail($seancePersonnelId);
        if ($seance->statut !== 'Confirmee') {
            return response()->json(['error' => 'Session non disponible.'], 400);
        }
        if ($seance->date_heure <= now()) {
            return response()->json(['error' => 'Session déjà passée.'], 400);
        }
        if (!$seance->canReserver()) {
            return response()->json(['error' => 'Aucune place disponible.'], 400);
        }
        $seance->client_id = Auth::id();
        $seance->reserver();
        return response()->json([
            'success' => true,
            'message' => 'Session privée réservée!',
            'places_restantes' => $seance->places_restantes
        ]);
    }
    public function annulerCollective(SeanceCollective $seanceCollective)
    {
        if (!$seanceCollective->participants()->where('user_id', Auth::id())->exists()) {
            return response()->json(['error' => 'Non inscrit.'], 400);
        }
        $seanceCollective->participants()->detach(Auth::id());
        return response()->json(['success' => true, 'message' => 'Réservation annulée!']);
    }
    public function annulerPersonnel(SeancePersonnel $seancePersonnel)
    {
        if ($seancePersonnel->client_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized.'], 403);
        }
        $seancePersonnel->annuler();
        return response()->json(['success' => true, 'message' => 'Session annulée!']);
    }
    public function getAvailablePlaces($seanceCollectiveId)
    {
        $seance = SeanceCollective::findOrFail($seanceCollectiveId);
        $maxPlaces = $seance->capacite ?? $seance->salle->capacite;
        $currentParticipants = $seance->participants()->count();
        return response()->json([
            'seance_id' => $seance->id,
            'places_totales' => $maxPlaces,
            'places_inscrits' => $currentParticipants,
            'places_restantes' => max(0, $maxPlaces - $currentParticipants),
            'est_complet' => ($maxPlaces - $currentParticipants) <= 0
        ]);
    }
}
