<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * Show registration form.
     */
    public function show()
    {
        return view('auth.register');
    }
    
    /**
     * Handle visitor registration as client.
     * Requires valid access_code provided by Manager.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'access_code' => 'required|string|size:8',
        ]);
        
        // Validate access_code exists and is not used
        $accessCode = strtoupper($validated['access_code']);
        $existingUser = User::where('access_code', $accessCode)
                         ->where('access_code_used', false)
                         ->first();
        
        if (!$existingUser) {
            return back()->withErrors(['access_code' => 'Code d\'accès invalide ou déjà utilisé.'])
                      ->withInput();
        }
        
        // Create new client account and mark access_code as used
        $user = User::create([
            'nom' => $validated['nom'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'client',
            'access_code_used' => true,
        ]);
        
        // Login the user
        auth()->login($user);
        
        return redirect()->route('client.sessions')
                        ->with('success', 'Compte créé! Bienvenue ' . $user->nom);
    }
}
