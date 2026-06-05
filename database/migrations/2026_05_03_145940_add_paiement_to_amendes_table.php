<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('amendes', function (Blueprint $table) {
            $table->boolean('payee')->default(false)->after('date_retour_prevue');
            $table->date('date_paiement')->nullable()->after('payee');
        });
    }

    public function down(): void
    {
        Schema::table('amendes', function (Blueprint $table) {
            $table->dropColumn(['payee', 'date_paiement']);
        });
    }
};
