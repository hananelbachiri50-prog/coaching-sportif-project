<?php

namespace App\Console\Commands;

use App\Models\Salle;
use App\Models\SeanceCollective;
use Illuminate\Console\Command;

class UpdateActivityImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
protected $signature = 'activities:update-images';

    /**
     * The console command description.
     *
     * @var string
     */
protected $description = 'Update Activity (Salle) images for Cardio/Crossfit and add coach tips to sessions';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('=== Updating Salle Images to External URLs ===');
        $this->newLine();

        // Define the new external image URLs
        $cardioImageUrl = 'https://images.unsplash.com/photo-1518611012118-696072aa579a?q=80&w=1000&auto=format&fit=crop';
        $crossTrainingImageUrl = 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=1000&auto=format&fit=crop';

        // Find and update Cardio Training (using 'Cardio' in the name)
        $cardio = Salle::where('nom', 'like', '%Cardio%')->first();
        if ($cardio) {
            $cardio->image = $cardioImageUrl;
            $cardio->save();
            $this->info('✓ Updated Cardio Training');
            $this->line('  Name: ' . $cardio->nom);
            $this->line('  New Image URL: ' . $cardio->image);
            $this->line('  Image URL (accessor): ' . $cardio->image_url);
            $this->newLine();
        } else {
            $this->warn('✗ Cardio Training record not found!');
            $this->newLine();
        }

        // Find and update Cross Training (using 'Cross' in the name)
        $cross = Salle::where('nom', 'like', '%Cross%')->first();
        if ($cross) {
            $cross->image = $crossTrainingImageUrl;
            $cross->save();
            $this->info('✓ Updated Cross Training');
            $this->line('  Name: ' . $cross->nom);
            $this->line('  New Image URL: ' . $cross->image);
            $this->line('  Image URL (accessor): ' . $cross->image_url);
            $this->newLine();
        } else {
            $this->warn('✗ Cross Training record not found!');
            $this->newLine();
        }

        // Update coach tips for Cardio sessions
        $this->info('=== Updating Coach Tips ===');
        $cardioSessions = SeanceCollective::whereHas('salle', function($query) {
            $query->where('nom', 'like', '%Cardio%');
        })->get();

        foreach ($cardioSessions as $session) {
            $session->update([
                'coach_tip' => 'Start with a 5-minute warm-up, maintain a steady pace, and focus on your breathing. Stay hydrated throughout the session!'
            ]);
        }

        if ($cardioSessions->count() > 0) {
            $this->info('✓ Updated ' . $cardioSessions->count() . ' Cardio sessions with coach tips');
        }

        // Update coach tips for CrossFit sessions
        $crossSessions = SeanceCollective::whereHas('salle', function($query) {
            $query->where('nom', 'like', '%Cross%');
        })->get();

        foreach ($crossSessions as $session) {
            $session->update([
                'coach_tip' => 'Perfect your form first, then increase intensity. Always listen to your body and communicate any concerns with your coach!'
            ]);
        }

        if ($crossSessions->count() > 0) {
            $this->info('✓ Updated ' . $crossSessions->count() . ' CrossFit sessions with coach tips');
        }

        $this->newLine();

        // Verification
        $this->info('=== Verification ===');
        $salles = Salle::all();
        foreach ($salles as $salle) {
            $this->line($salle->nom . ' -> image_url: ' . $salle->image_url);
        }

        $this->newLine();
        $this->info('Done! Images and coach tips updated successfully.');

        return Command::SUCCESS;
    }
}
