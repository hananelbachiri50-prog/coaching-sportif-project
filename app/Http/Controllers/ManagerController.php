<?php

namespace App\Http\Controllers;

use App\Models\SeanceCollective;
use App\Models\Salle;
use App\Models\User;
use App\Models\Transformation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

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
     * Display dashboard with stats.
     */
    public function dashboard()
    {
        $clientsCount = User::where('role', 'client')->count();
        $sessionsToday = SeanceCollective::whereDate('date_heure', today())
                                    ->where('statut', 'Confirmee')
                                    ->count();
        $pendingSessionsCount = SeanceCollective::where('statut', 'EnAttente')->count();
        $recentSessions = SeanceCollective::with(['coach', 'salle'])
                                    ->latest('date_heure')
                                    ->limit(5)
                                    ->get();

        return view('manager.dashboard', compact('clientsCount', 'sessionsToday', 'pendingSessionsCount', 'recentSessions'));
    }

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
     */
    public function valider(SeanceCollective $seanceCollective)
    {
        if ($seanceCollective->statut !== 'EnAttente') {
            return redirect()->route('manager.pending')
                            ->with('error', 'Impossible de confirmer cette session.');
        }

        $seanceCollective->update([
            'is_validated' => true,
            'statut' => 'Confirmee',
        ]);

        return redirect()->route('manager.pending')
                        ->with('success', 'Session validée et confirmée avec succès!');
    }
    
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

    public function manageSalles()
    {
        $salles = Salle::all();
        return view('manager.salles', compact('salles'));
    }

    public function storeSalle(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255|unique:salles,nom',
            'capacite' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/salles'), $imageName);
            $validated['image'] = 'images/salles/' . $imageName;
        }

        Salle::create($validated);

        return redirect()->route('manager.salles')
                        ->with('success', 'Salle créée!');
    }
    
    public function updateSalle(Request $request, Salle $salle)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255|unique:salles,nom,' . $salle->id,
            'capacite' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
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
    
    public function destroySalle(Salle $salle)
    {
        if ($salle->image && file_exists(public_path($salle->image))) {
            unlink(public_path($salle->image));
        }
        
        $salle->delete();
        
        return redirect()->route('manager.salles')
                        ->with('success', 'Salle supprimée!');
    }

    public function show(SeanceCollective $seanceCollective)
    {
        $seanceCollective->load(['coach', 'salle', 'participants']);
        return view('manager.show', compact('seanceCollective'));
    }
    
    public function createCoach(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);
        
        $coach = User::create([
            'nom' => $validated['nom'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'coach',
        ]);
        
        return redirect()->route('manager.users')
                        ->with('success', 'Coach ' . $coach->nom . ' créé!');
    }
    
    public function createClient(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);
        
        do {
            $accessCode = strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));
        } while (User::where('access_code', $accessCode)->exists());
        
        $client = User::create([
            'nom' => $validated['nom'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'client',
            'access_code' => $accessCode,
            'access_code_used' => false,
        ]);
        
        return redirect()->route('manager.users')
                        ->with('success', "Client {$client->nom} créé! Code d'accès: {$accessCode}");
    }
    
    public function users()
    {
        $users = User::orderBy('nom')->get();
        return view('manager.users', compact('users'));
    }

    public function createSession()
    {
        $salles = Salle::all();
        $coaches = User::where('role', 'coach')->get();
        return view('manager.create-session', compact('salles', 'coaches'));
    }

    public function storeSession(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'date_heure' => 'required|date|after:now',
            'salle_id' => 'required|exists:salles,id',
            'capacite' => 'nullable|integer|min:1',
            'coach_id' => 'required|exists:users,id',
        ]);

        SeanceCollective::create([
            'titre' => $validated['titre'],
            'date_heure' => $validated['date_heure'],
            'salle_id' => $validated['salle_id'],
            'capacite' => $validated['capacite'],
            'coach_id' => $validated['coach_id'],
            'statut' => 'Confirmee',
        ]);

        return redirect()->route('manager.sessions')
                        ->with('success', 'Séance créée et confirmée avec succès!');
    }
    
    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('manager.users')
                            ->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }
        
        $user->delete();
        
        return redirect()->route('manager.users')
                        ->with('success', 'Utilisateur supprimé.');
    }

    public function transformations()
    {
        $transformations = Transformation::latest()->get();
        return view('manager.transformations', compact('transformations'));
    }

    public function storeTransformation(Request $request)
    {
        $request->validate([
            'client_name' => 'required|string|max:255',
            'image_before' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image_after' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
        ]);

        $pathBefore = $request->file('image_before')->store('transformations', 'public');
        $pathAfter = $request->file('image_after')->store('transformations', 'public');

        Transformation::create([
            'client_name' => $request->client_name,
            'image_before' => $pathBefore,
            'image_after' => $pathAfter,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Transformation ajoutée avec succès!');
    }
}

