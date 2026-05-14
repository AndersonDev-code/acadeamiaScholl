

<?php
// database/migrations/2024_01_01_000001_create_permissions_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table des permissions disponibles dans le système
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();        // ex: gestion_etudiants
            $table->string('label');                 // ex: Gestion des Etudiants
            $table->string('groupe');                // ex: Etudiants, Matieres...
            $table->string('description')->nullable();
            $table->timestamps();
        });

        // Table pivot : permissions accordées à chaque utilisateur
        Schema::create('user_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('permission_id')->constrained('permissions')->onDelete('cascade');
            $table->boolean('accordee')->default(true);
            $table->timestamps();

            $table->unique(['user_id', 'permission_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_permissions');
        Schema::dropIfExists('permissions');
    }
};
