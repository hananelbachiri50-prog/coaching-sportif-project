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
        Schema::create('seance_collectives', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->dateTime('date_heure');
            $table->enum('statut', ['EnAttente', 'Confirmee', 'Refusee', 'Annulee', 'Terminee'])->default('EnAttente');
            $table->foreignId('coach_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('salle_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seance_collectives');
    }
};
