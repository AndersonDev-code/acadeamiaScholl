<?php
// app/Models/Niveau.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Niveau extends Model
{
    use HasFactory;
    protected $fillable = [ 'numero', 'code', 'specialite_id'];

    public function specialite() { return $this->belongsTo(Specialite::class); }
    public function etudiants()  { return $this->hasMany(Etudiant::class); }
    public function matieres()   { return $this->hasMany(Matiere::class); }

    // Chemin complet : ISPCB > Licence > Informatique > Génie Logiciel > Niveau 3
    public function getCheminCompletAttribute(): string
    {
        $s = $this->specialite;
        $f = $s?->filiere;
        $c = $f?->cycle;
        $e = $c?->etablissement;
        return implode(' › ', array_filter([
            $e?->nom, $c?->nom, $f?->nom, $s?->nom, $this->nom
        ]));
    }
}
