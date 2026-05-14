

<?php
// database/migrations/2024_01_01_000004_create_matieres_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matieres', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('code')->unique();
            $table->integer('coefficient')->default(1);
            $table->integer('credits')->default(1);
            $table->string('semestre')->default('S1');          // S1 ou S2
            $table->foreignId('niveau_id')->constrained('niveaux')->onDelete('cascade');
            $table->foreignId('enseignant_id')->nullable()->constrained('users')->onDelete('set null');
            // Pondération configurable par matière (override de la config globale)
            $table->decimal('poids_cc',  4, 2)->nullable();     // null = utiliser config/notes.php
            $table->decimal('poids_tpe', 4, 2)->nullable();
            $table->decimal('poids_sn',  4, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matieres');
    }
};
