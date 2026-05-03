<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('seance_collectives', function (Blueprint $table) {
            // Add coach_tip field to store coaching advice/tips for each activity
            $table->text('coach_tip')->nullable()->after('salle_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('seance_collectives', function (Blueprint $table) {
            $table->dropColumn('coach_tip');
        });
    }
};
