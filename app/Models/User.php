<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'prenom', 'email', 'password', 'role', 'phone', 'photo', 'actif',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'actif'             => 'boolean',
    ];

    // ─── Relations ────────────────────────────────────────────────
    public function etudiant()
    {
        return $this->hasOne(Etudiant::class); 
    }

    public function matieres()
    {
        return $this->hasMany(Matiere::class, 'enseignant_id');
    }

    public function permissions()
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

    /**
     * Vérifie si l'utilisateur a l'un des rôles donnés.
     * Ex: $user->hasRole('admin', 'enseignant')
     */
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles);
    }

    // ─── Vérification permission dynamique ────────────────────────
    /**
     * Vérifie si l'utilisateur peut faire une action.
     * - super_admin : OUI à tout
     * - admin       : OUI à tout
     * - enseignant  : OUI si la permission est accordée dans user_permissions
     * - etudiant    : NON (sauf permissions explicites)
     */
    public function peutFaire(string $permission): bool
    {
        // Super admin et admin ont tout
        if ($this->isAdmin()) {
            return true;
        }

        // Vérifier dans la table user_permissions
        return $this->permissions()
                    ->where('name', $permission)
                    ->wherePivot('accordee', true)
                    ->exists();
    }

    // ─── Initiales pour avatar ─────────────────────────────────────
    public function getInitialesAttribute(): string
    {
        $parts = explode(' ', trim($this->name));
        if (count($parts) >= 2) {
            return strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
        }
        return strtoupper(substr($this->name, 0, 2));
    }
}
