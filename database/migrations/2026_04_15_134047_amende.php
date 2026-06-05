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
        Schema::create('amendes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('emprunt_id')->constrained()->onDelete('cascade');
            $table->foreignId('retour_id')->constrained()->onDelete('cascade');
            $table->decimal('prix', 8, 2);
            $table->date('date_amende');
            $table->date('date_retour_prevue');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('amendes');
    }
};
