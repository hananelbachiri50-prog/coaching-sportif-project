<?php

namespace App\Http\Controllers;

use App\Models\SeanceCollective;
use App\Models\Salle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManagerController extends Controller
{
    /**
     * Display all sessions.
     */
    public function index()
    {
        $sessions = SeanceCollective::with(['coach', 'salle'])
                        ->orderBy('date_heure', 'desc')
                        ->get();
        
        return view('manager.sessions', compact('sessions'));
    }

    /**
     * Display pending sessions waiting for validation.
     */
    public function pending()
    {
        $pendingSessions = SeanceCollective::where('statut', 'EnAttente')
                        ->with(['coach', 'salle'])
                        ->orderBy('date_heure', 'asc')
                        ->get();
        
        return view('manager.pending', compact('pendingSessions'));
    }

/**
     * Valider (confirm) a session.
     * Sets both is_validated=true and statut='Confirmee'.
     */
    public function valider(SeanceCollective $seanceCollective)
    {
        if ($seanceCollective->statut !== 'EnAttente') {
            return redirect()->route('manager.pending')
                            ->with('error', 'Impossible de confirmer cette session.');
        }

        // Set is_validated=true AND change statut to Confirmee
        $seanceCollective->update([
            'is_validated' => true,
            'statut' => 'Confirmee',
        ]);

        return redirect()->route('manager.pending')
                        ->with('success', 'Session validée et confirmée avec succès!');
    }
    
    /**
     * Validate a session (mark as reviewed by Manager but don't confirm yet).
     * Only sets is_validated=true, keeping statut unchanged.
     */
    public function validateSession(SeanceCollective $seanceCollective)
    {
        if ($seanceCollective->is_validated) {
            return redirect()->route('manager.pending')
                            ->with('error', 'Cette session est déjà validée.');
        }

        $seanceCollective->update(['is_validated' => true]);

        return redirect()->route('manager.pending')
                        ->with('success', 'Session marquée comme validée.');
    }

    /**
     * Rejeter (reject) a session.
     */
    public function rejeter(SeanceCollective $seanceCollective)
    {
        if ($seanceCollective->statut !== 'EnAttente') {
            return redirect()->route('manager.pending')
                            ->with('error', 'Impossible de rejeter cette session.');
        }

        $seanceCollective->update(['statut' => 'Refusee']);

        return redirect()->route('manager.pending')
                        ->with('success', 'Session rejetée!');
    }

    /**
     * Annuler (cancel) a session.
     */
    public function annuler(SeanceCollective $seanceCollective)
    {
        if (!in_array($seanceCollective->statut, ['Confirmee', 'EnAttente'])) {
            return redirect()->route('manager.sessions')
                            ->with('error', 'Impossible d\'annuler cette session.');
        }

        $seanceCollective->update(['statut' => 'Annulee']);

        return redirect()->route('manager.sessions')
                        ->with('success', 'Session annulée!');
    }

    /**
     * Terminer (mark as completed) a session.
     */
    public function terminer(SeanceCollective $seanceCollective)
    {
        if ($seanceCollective->statut !== 'Confirmee') {
            return redirect()->route('manager.sessions')
                            ->with('error', 'Impossible de terminer cette session.');
        }

        $seanceCollective->update(['statut' => 'Terminee']);

        return redirect()->route('manager.sessions')
                        ->with('success', 'Session terminée!');
    }

    /**
     * Manage rooms.
     */
    public function manageSalles()
    {
        $salles = Salle::all();
        return view('manager.salles', compact('salles'));
    }

/**
     * Store a new room.
     */
    public function storeSalle(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255|unique:salles,nom',
            'capacite' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/salles'), $imageName);
            $validated['image'] = 'images/salles/' . $imageName;
        }

        Salle::create($validated);

        return redirect()->route('manager.salles')
                        ->with('success', 'Salle créée!');
    }
    
    /**
     * Update a room.
     */
    public function updateSalle(Request $request, Salle $salle)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255|unique:salles,nom,' . $salle->id,
            'capacite' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($salle->image && file_exists(public_path($salle->image))) {
                unlink(public_path($salle->image));
            }
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/salles'), $imageName);
            $validated['image'] = 'images/salles/' . $imageName;
        }

        $salle->update($validated);

        return redirect()->route('manager.salles')
                        ->with('success', 'Salle mise à jour!');
    }
    
    /**
     * Delete a room.
     */
    public function destroySalle(Salle $salle)
    {
        // Delete image if exists
        if ($salle->image && file_exists(public_path($salle->image))) {
            unlink(public_path($salle->image));
        }
        
        $salle->delete();
        
        return redirect()->route('manager.salles')
                        ->with('success', 'Salle supprimée!');
    }

/**
     * Display session details.
     */
    public function show(SeanceCollective $seanceCollective)
    {
        $seanceCollective->load(['coach', 'salle', 'participants']);
        return view('manager.show', compact('seanceCollective'));
    }
    
/**
     * User management - create coach account.
     */
    public function createCoach(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);
        
        $coach = \App\Models\User::create([
            'nom' => $validated['nom'],
            'email' => $validated['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
            'role' => 'coach',
        ]);
        
        return redirect()->route('manager.users')
                        ->with('success', 'Coach ' . $coach->nom . ' créé!');
    }
    
/**
     * User management - create client account.
     * Generates unique access_code for client verification.
     */
    public function createClient(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);
        
        // Generate unique 8-character access code
        do {
            $accessCode = strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));
        } while (\App\Models\User::where('access_code', $accessCode)->exists());
        
        $client = \App\Models\User::create([
            'nom' => $validated['nom'],
            'email' => $validated['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
            'role' => 'client',
            'access_code' => $accessCode,
            'access_code_used' => false,
        ]);
        
        return redirect()->route('manager.users')
                        ->with('success', "Client {$client->nom} créé! Code d'accès: {$accessCode}");
    }
    
    /**
     * User management page.
     */
    public function users()
    {
        $users = \App\Models\User::orderBy('nom')->get();
        return view('manager.users', compact('users'));
    }
    
    /**
     * Delete a user account.
     */
    public function destroyUser(\App\Models\User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('manager.users')
                            ->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }
        
        $user->delete();
        
        return redirect()->route('manager.users')
                        ->with('success', 'Utilisateur supprimé.');
    }
}
