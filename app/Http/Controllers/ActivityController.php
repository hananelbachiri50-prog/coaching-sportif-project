<?php

namespace App\Http\Controllers;

use App\Models\SeanceCollective;
use Illuminate\Pagination\Paginator;

class ActivityController extends Controller
{
    /**
     * Display a paginated list of all collective training activities.
     * Filters for confirmed sessions in the future and includes related data.
     */
    public function index()
    {
        // Get confirmed, upcoming collective sessions paginated (6 per page for grid display)
        $activities = SeanceCollective::with(['coach', 'salle'])
            ->where('statut', 'Confirmee')
            ->where('date_heure', '>', now())
            ->orderBy('date_heure', 'asc')
            ->paginate(6);

        return view('activities.index', compact('activities'));
    }

    /**
     * Display details of a specific activity/session.
     */
    public function show(SeanceCollective $activity)
    {
        // Load relationships
        $activity->load(['coach', 'salle', 'participants']);

        // Redirect if activity is not confirmed
        if ($activity->statut !== 'Confirmee') {
            return redirect()->route('activities.index')
                ->with('error', 'This activity is not available.');
        }

        return view('activities.show', compact('activity'));
    }

    /**
     * Join an activity (for authenticated users).
     */
    public function join(SeanceCollective $activity)
    {
        // Check authentication
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Check if user already joined
        if ($activity->participants()->where('user_id', auth()->id())->exists()) {
            return redirect()->route('activities.show', $activity)
                ->with('info', 'You are already registered for this activity.');
        }

        // Check if there are available places
        if ($activity->places_restantes <= 0) {
            return redirect()->route('activities.show', $activity)
                ->with('error', 'No places available for this activity.');
        }

        // Add user to activity
        $activity->participants()->attach(auth()->id());

        return redirect()->route('activities.show', $activity)
            ->with('success', 'Successfully registered for this activity!');
    }

    /**
     * Leave an activity (for authenticated users).
     */
    public function leave(SeanceCollective $activity)
    {
        // Check authentication
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Check if user is registered
        if (!$activity->participants()->where('user_id', auth()->id())->exists()) {
            return redirect()->route('activities.show', $activity)
                ->with('error', 'You are not registered for this activity.');
        }

        // Remove user from activity
        $activity->participants()->detach(auth()->id());

        return redirect()->route('activities.show', $activity)
            ->with('success', 'Successfully unregistered from this activity.');
    }
}
