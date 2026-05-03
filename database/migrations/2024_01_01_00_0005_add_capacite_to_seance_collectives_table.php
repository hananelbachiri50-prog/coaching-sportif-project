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
            $table->integer('capacite')->nullable()->after('salle_id');
            // nullable means: use salle->capacite if not set
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('seance_collectives', function (Blueprint $table) {
            $table->dropColumn('capacite');
        });
    }
};
