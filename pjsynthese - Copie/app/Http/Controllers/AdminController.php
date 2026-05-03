<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Display user management (coaches and managers).
     * Only accessible to manager role.
     */
    public function index()
    {
        $users = User::orderBy('nom')->get();
        return view('admin.users', compact('users'));
    }
    
    /**
     * Create new coach account.
     * Only manager can access this.
     */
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
        
        return redirect()->route('admin.users')
                        ->with('success', 'Coach ' . $coach->nom . ' créé!');
    }
    
    /**
     * Delete a user account.
     */
    public function destroy(User $user)
    {
        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users')
                            ->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }
        
        $user->delete();
        
        return redirect()->route('admin.users')
                        ->with('success', 'Utilisateur supprimé.');
    }
}
