<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SeanceCollective;
use Illuminate\Support\Facades\Auth;

class VisitorController extends Controller
{
    /**
     * Display public homepage with coaches and their offerings.
     */
    public function index()
    {
        // Get all coaches with their confirmed upcoming sessions
        $coaches = User::where('role', 'coach')
                     ->with(['seanceCollectives' => function($query) {
                         $query->where('statut', 'Confirmee')
                               ->where('date_heure', '>', now())
                               ->orderBy('date_heure', 'asc');
                     }])
                     ->get();
        
        return view('visitor.index', compact('coaches'));
    }
    
    /**
     * Display details of a specific coach.
     */
    public function coachProfile(User $user)
    {
        if ($user->role !== 'coach') {
            return redirect()->route('visitor.index')
                            ->with('error', 'Ce nest pas un coach.');
        }
        
        $upcomingSessions = $user->seanceCollectives()
                            ->where('statut', 'Confirmee')
                            ->where('date_heure', '>', now())
                            ->with('salle')
                            ->orderBy('date_heure', 'asc')
                            ->get();
        
        return view('visitor.coach', compact('user', 'upcomingSessions'));
    }
}
