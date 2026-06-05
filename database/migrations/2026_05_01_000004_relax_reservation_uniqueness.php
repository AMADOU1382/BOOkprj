<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            // MySQL won't drop a unique index referenced by FK constraints — drop FKs first
            $table->dropForeign(['etudiant_id']);
            $table->dropForeign(['livre_id']);
            $table->dropUnique(['etudiant_id', 'livre_id']);
            $table->index(['etudiant_id', 'livre_id', 'statut']);
            $table->foreign('etudiant_id')->references('id')->on('etudiants')->cascadeOnDelete();
            $table->foreign('livre_id')->references('id')->on('livres')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropForeign(['etudiant_id']);
            $table->dropForeign(['livre_id']);
            $table->dropIndex(['etudiant_id', 'livre_id', 'statut']);
            $table->unique(['etudiant_id', 'livre_id']);
            $table->foreign('etudiant_id')->references('id')->on('etudiants')->cascadeOnDelete();
            $table->foreign('livre_id')->references('id')->on('livres')->cascadeOnDelete();
        });
    }
};
