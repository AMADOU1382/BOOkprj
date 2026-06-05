<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('livres', function (Blueprint $table) {
            $table->string('isbn', 32)->nullable()->unique()->after('id');
            $table->foreignId('categorie_id')->nullable()->after('auteur')->constrained('categories')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('livres', function (Blueprint $table) {
            $table->dropConstrainedForeignId('categorie_id');
            $table->dropUnique(['isbn']);
            $table->dropColumn('isbn');
        });
    }
};
