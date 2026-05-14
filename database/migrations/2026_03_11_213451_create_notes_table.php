


<?php
// database/migrations/2024_01_01_000005_create_notes_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')->constrained('etudiants')->onDelete('cascade');
            $table->foreignId('matiere_id')->constrained('matieres')->onDelete('cascade');
            $table->string('annee_academique');           // ex: 2025-2026

            // ── Semestre 1 ──────────────────────────────
            $table->decimal('s1_cc',  5, 2)->nullable();  // Contrôle Continu S1
            $table->decimal('s1_tpe', 5, 2)->nullable();  // TPE S1
            $table->decimal('s1_sn',  5, 2)->nullable();  // Session Normale S1
            $table->decimal('s1_moyenne', 5, 2)->nullable(); // Calculée : CC×30% + TPE×20% + SN×50%

            // ── Semestre 2 ──────────────────────────────
            $table->decimal('s2_cc',  5, 2)->nullable();
            $table->decimal('s2_tpe', 5, 2)->nullable();
            $table->decimal('s2_sn',  5, 2)->nullable();
            $table->decimal('s2_moyenne', 5, 2)->nullable();

            // ── Résultat annuel ─────────────────────────
            $table->decimal('moyenne_annuelle', 5, 2)->nullable(); // (S1 + S2) / 2
            $table->integer('credits_obtenus')->default(0);
            $table->enum('decision', ['valider', 'ratrapage', 'echoue'])->nullable();

            $table->text('observation')->nullable();
            $table->timestamps();

            // Contrainte unicité : un étudiant, une matière, une année
            $table->unique(['etudiant_id', 'matiere_id', 'annee_academique']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
