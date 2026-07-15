<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'prenom', 'email', 'password', 'role', 'phone', 'photo', 'actif',
    ];

    protected $hidden = ['password', 'remember_token'];

    /**
     * Nouvelle méthode de Casts (Standard Laravel 10/11)
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'actif'             => 'boolean',
        ];
    }

    // ─── Relations ────────────────────────────────────────────────
    public function etudiant(): HasOne
    {
        return $this->hasOne(Etudiant::class); 
    }

    public function matieres(): HasMany
    {
        return $this->hasMany(Matiere::class, 'enseignant_id');
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'user_permissions')
                    ->withPivot('accordee')
                    ->withTimestamps();
    }

    // ─── Helpers rôle ─────────────────────────────────────────────
    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'super_admin']);
    }

    public function isEnseignant(): bool
    {
        return $this->role === 'enseignant';
    }

    public function isEtudiant(): bool
    {
        return $this->role === 'etudiant';
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles);
    }

    // ─── Vérification permission dynamique (Optimisée) ────────────────────────
    public function peutFaire(string $permission): bool
    {
        // Admins ont tous les droits d'office
        if ($this->isAdmin()) {
            return true;
        }

        /**
         * OPTIMISATION : Si la relation est déjà chargée (Eager Loading via un controlleur),
         * on utilise la collection en mémoire pour éviter de frapper la base de données à chaque ligne.
         */
        if ($this->relationLoaded('permissions')) {
            return $this->permissions
                        ->where('name', $permission)
                        ->where('pivot.accordee', true)
                        ->isNotEmpty();
        }

        // Sinon, on effectue une seule requête exist() rapide
        return $this->permissions()
                    ->where('name', $permission)
                    ->wherePivot('accordee', true)
                    ->exists();
    }

    // ─── Initiales pour avatar (Sécurisé UTF-8) ─────────────────────────────────────
    public function getInitialesAttribute(): string
    {
        $parts = explode(' ', trim($this->name));
        
        if (count($parts) >= 2) {
            // Str::substr() de Laravel gère parfaitement les accents (UTF-8)
            return Str::upper(Str::substr($parts[0], 0, 1) . Str::substr($parts[1], 0, 1));
        }
        
        return Str::upper(Str::substr($this->name, 0, 2));
    }
}