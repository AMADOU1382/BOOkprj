<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('admin');
        Schema::dropIfExists('superadmin');
    }

    public function down(): void
    {
        Schema::create('admin', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });

        Schema::create('superadmins', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
    }
};