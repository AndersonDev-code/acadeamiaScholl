

<?php
// database/migrations/2024_01_01_000002_create_structure_academique_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Etablissements (ISPCB, ESGB...)
        Schema::create('etablissements', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('code')->unique();
            $table->string('adresse')->nullable();
            $table->string('telephone')->nullable();
            $table->string('email')->nullable();
            $table->string('logo')->nullable();
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });

        // 2. Cycles (Licence, Master, Doctorat...)
        Schema::create('cycles', function (Blueprint $table) {
            $table->id();
            $table->string('nom');               // ex: Licence
            $table->string('code')->unique();    // ex: LIC
            $table->integer('duree_annees')->default(3);
            $table->foreignId('etablissement_id')->constrained('etablissements')->onDelete('cascade');
            $table->timestamps();
        });

        // 3. Filières (Informatique, Gestion...)
        Schema::create('filieres', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('code')->unique();
            $table->text('cycle')->nullable();
            $table->timestamps();
        });

        // 4. Spécialités (Génie Logiciel, Réseaux...)
        Schema::create('specialites', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->foreignId('filiere_id')->constrained('filieres')->onDelete('cascade');
            $table->timestamps();
        });

        // 5. Niveaux (Licence 1, Licence 2, Licence 3...)
        Schema::create('niveaux', function (Blueprint $table) {
            $table->id();
            $table->integer('numero');           // ex: 3
            $table->string('code')->nullable();
            $table->foreignId('specialite_id')->constrained('specialites')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('niveaux');
        Schema::dropIfExists('specialites');
        Schema::dropIfExists('filieres');
        Schema::dropIfExists('cycles');
        Schema::dropIfExists('etablissements');
    }
};
