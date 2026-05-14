

<?php
// database/migrations/2024_01_01_000003_create_etudiants_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('etudiants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('niveau_id')->constrained('niveaux')->onDelete('restrict');
            $table->string('matricule')->unique();
            $table->date('date_naissance')->nullable();
            $table->string('nom_specialite')->nullable();
            $table->string('telephone')->nullable();
            $table->string('diplome')->nullable();
            $table->enum('sexe', ['M', 'F'])->nullable();        // ex: 2025-2026
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('etudiants');
    }
};
