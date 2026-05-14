<?php
// app/Models/Matiere.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Matiere extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 'code', 'credits', 'semestre',
        'niveau_id', 'enseignant_id',
        'poids_cc', 'poids_tpe', 'poids_sn',
    ];

    // ─── Relations ───────────────────────────────────────────────
    public function niveau()      { return $this->belongsTo(Niveau::class); }
    public function enseignant()  { return $this->belongsTo(User::class, 'enseignant_id'); }
    public function notes()       { return $this->hasMany(Note::class); }

    // ─── Pondération effective (matière ou config globale) ────────
    public function getPoidsCC():  float { return $this->poids_cc  ?? config('notes.poids.cc',  0.30); }
    public function getPoidsTpe(): float { return $this->poids_tpe ?? config('notes.poids.tpe', 0.20); }
    public function getPoidsSn():  float { return $this->poids_sn  ?? config('notes.poids.sn',  0.50); }

    public function calculerMoyenne(?float $cc, ?float $tpe, ?float $sn): ?float
    {
        if ($sn === null) return null;

        $moy = 0;
        if ($cc  !== null) $moy += $cc  * $this->getPoidsCC();
        if ($tpe !== null) $moy += $tpe * $this->getPoidsTpe();
        $moy += $sn * $this->getPoidsSn();

        // Recalibrer si certaines composantes manquent
        $totalPoids = ($cc  !== null ? $this->getPoidsCC()  : 0)
                    + ($tpe !== null ? $this->getPoidsTpe() : 0)
                    + $this->getPoidsSn();

        return round($totalPoids > 0 ? $moy / $totalPoids : $sn, 2);
    }
}
