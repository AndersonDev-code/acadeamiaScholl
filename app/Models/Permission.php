<?php
// app/Models/Permission.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends Model
{
    protected $fillable = ['name', 'label', 'groupe', 'description'];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_permissions')
                    ->withPivot('accordee')
                    ->withTimestamps();
    }

    /**
     * Toutes les permissions groupées pour l'affichage (Optimisé au niveau SQL)
     */
    public static function parGroupe(): array
    {
        return self::orderBy('groupe')->get()->groupBy('groupe')->toArray();
    }
}