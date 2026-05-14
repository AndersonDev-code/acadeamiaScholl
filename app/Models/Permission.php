<?php
// app/Models/Permission.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = ['name', 'label', 'groupe', 'description'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_permissions')
                    ->withPivot('accordee')
                    ->withTimestamps();
    }

    // Toutes les permissions groupées (pour l'affichage)
    public static function parGroupe(): array
    {
        return self::all()->groupBy('groupe')->toArray();
    }
}
