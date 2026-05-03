<?php

namespace App\Http\Controllers;

use App\Models\SeanceCollective;
use App\Models\Salle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CoachController extends Controller
{
    /**
     * Display a listing of sessions proposed by the coach.
     */
    public function index()
    {
        $sessions = SeanceCollective::where('coach_id', Auth::id())
                        ->with('salle')
                        ->orderBy('date_heure', 'desc')
                        ->get();
        
        return view('coach.sessions', compact('sessions'));
    }

    /**
     * Show the form for creating a new session.
     */
    public function create()
    {
        $salles = Salle::all();
        return view('coach.create', compact('salles'));
    }

    /**
     * Proposer (propose) a new collective session.
     * Default status: 'EnAttente'
     */
    public function proposer(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'date_heure' => 'required|date|after:now',
            'salle_id' => 'required|exists:salles,id',
        ]);

$session = SeanceCollective::create([
            'titre' => $validated['titre'],
            'date_heure' => $validated['date_heure'],
            'statut' => 'EnAttente',
            'coach_id' => Auth::id(),
            'salle_id' => $validated['salle_id'],
        ]);

        return redirect()->route('coach.sessions')
                        ->with('success', 'Session proposée avec succès! En attente de validation du manager.');
    }

    /**
     * Display the specified session.
     */
    public function show(SeanceCollective $seanceCollective)
    {
        // Ensure coach can only view their own sessions
        if ($seanceCollective->coach_id !== Auth::id()) {
            return redirect()->route('coach.sessions')
                            ->with('error', 'Vous n\'avez pas accès à cette session.');
        }

        $seanceCollective->load(['salle', 'participants']);

        return view('coach.show', compact('seanceCollective'));
    }

    /**
     * Update session information (only if still in EnAttente status).
     */
    public function update(Request $request, SeanceCollective $seanceCollective)
    {
        if ($seanceCollective->coach_id !== Auth::id()) {
            return redirect()->route('coach.sessions')
                            ->with('error', 'Vous n\'avez pas accès à cette session.');
        }

if ($seanceCollective->statut !== 'EnAttente') {
            return redirect()->route('coach.sessions')
                            ->with('error', 'Impossible de modifier une session déjà traitée.');
        }

        $validated = $request->validate([
            'titre' => 'sometimes|string|max:255',
            'date_heure' => 'sometimes|date|after:now',
            'salle_id' => 'sometimes|exists:salles,id',
        ]);

        $seanceCollective->update($validated);

        return redirect()->route('coach.sessions')
                        ->with('success', 'Session mise à jour avec succès!');
    }
}
