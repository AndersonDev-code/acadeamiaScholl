<?php
// app/Models/Etablissement.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Etablissement extends Model
{
    use HasFactory;
    protected $fillable = ['nom', 'code', 'adresse', 'telephone', 'email', 'logo', 'actif'];
    protected $casts = ['actif' => 'boolean'];

    public function cycles() { return $this->hasMany(Cycle::class); }

    public function getNombreEtudiantsAttribute(): int
    {
        return $this->cycles->flatMap->filieres
                    ->flatMap->specialites
                    ->flatMap->niveaux
                    ->flatMap->etudiants
                    ->count();
    }
}
