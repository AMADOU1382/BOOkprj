<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')->constrained('etudiants')->cascadeOnDelete();
            $table->foreignId('livre_id')->constrained('livres')->cascadeOnDelete();
            $table->date('date_reservation');
            $table->enum('statut', ['en_attente', 'disponible', 'annulée'])->default('en_attente');
            $table->timestamps();

            $table->unique(['etudiant_id', 'livre_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
