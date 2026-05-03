<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     * Restricts access based on user role.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role  The required role (manager, coach, client)
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter.');
        }

        // Check if user has the required role
        if (Auth::user()->role !== $role) {
            $roleLabels = [
                'manager' => 'manager',
                'coach' => 'coach',
                'client' => 'client',
            ];
            $label = $roleLabels[$role] ?? $role;
            
            return redirect()->route('home')->with('error', "Accès réservé aux {$label}s.");
        }

        return $next($request);
    }
}
