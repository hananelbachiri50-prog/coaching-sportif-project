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
Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('etat'); // 'neuf', 'bon', 'abime', 'hors_service'
            $table->integer('quantite');
            $table->string('image')->nullable();
            $table->foreignId('salle_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
