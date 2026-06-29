<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécuter les migrations.
     */
    public function up(): void
    {
        Schema::create('presences', function (Blueprint $table) {
            $table->id();

            // Employé concerné
            $table->foreignId('employe_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Date de présence
            $table->date('date');

            // Heure d'arrivée
            $table->time('heure_arrivee')->nullable();

            // Heure de départ
            $table->time('heure_depart')->nullable();

            // Statut
            $table->enum('statut', [
                'Présent',
                'Retard',
                'Absent'
            ])->default('Présent');

            // Minutes de retard
            $table->integer('minutes_retard')->default(0);

            // Empêche deux pointages pour le même employé le même jour
            $table->unique(['employe_id', 'date']);

            $table->timestamps();
        });
    }

    /**
     * Annuler les migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presences');
    }
};