<?php
// app/Models/Note.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Note extends Model
{
    use HasFactory;

    protected $fillable = [
        'etudiant_id', 'matiere_id', 'annee_academique',
        // Semestre 1
        's1_cc', 's1_tpe', 's1_sn', 's1_moyenne',
        // Semestre 2
        's2_cc', 's2_tpe', 's2_sn', 's2_moyenne',
        // Annuel
        'moyenne_annuelle', 'credits_obtenus', 'decision', 'observation',
    ];

    protected $casts = [
        's1_cc' => 'float', 's1_tpe' => 'float', 's1_sn' => 'float', 's1_moyenne' => 'float',
        's2_cc' => 'float', 's2_tpe' => 'float', 's2_sn' => 'float', 's2_moyenne' => 'float',
        'moyenne_annuelle' => 'float',
    ];

    // ─── Relations ───────────────────────────────────────────────
    public function etudiant() { return $this->belongsTo(Etudiant::class); }
    public function matiere()  { return $this->belongsTo(Matiere::class); }

    // ─── Calcul automatique avant sauvegarde ─────────────────────
    protected static function booted(): void
    {
        static::saving(function (Note $note) {
            $matiere = $note->matiere ?? Matiere::find($note->matiere_id);
            if (!$matiere) return;

            // Calculer moyenne S1
            $note->s1_moyenne = $matiere->calculerMoyenne(
                $note->s1_cc, $note->s1_tpe, $note->s1_sn
            );

            // Calculer moyenne S2
            $note->s2_moyenne = $matiere->calculerMoyenne(
                $note->s2_cc, $note->s2_tpe, $note->s2_sn
            );

            // Calculer moyenne annuelle = (S1 + S2) / 2
            if ($note->s1_moyenne !== null && $note->s2_moyenne !== null) {
                $note->moyenne_annuelle = round(($note->s1_moyenne + $note->s2_moyenne) / 2, 2);
            } elseif ($note->s1_moyenne !== null) {
                $note->moyenne_annuelle = $note->s1_moyenne;
            } elseif ($note->s2_moyenne !== null) {
                $note->moyenne_annuelle = $note->s2_moyenne;
            }

            // Calculer la décision
            if ($note->moyenne_annuelle !== null) {
                $seuils = config('notes.seuils');
                if ($note->moyenne_annuelle >= $seuils['validation']) {
                    $note->decision         = 'valider';
                    $note->credits_obtenus  = $matiere->credits ?? 0;
                } elseif ($note->moyenne_annuelle >= $seuils['ratrapage']) {
                    $note->decision        = 'ratrapage';
                    $note->credits_obtenus = 0;
                } else {
                    $note->decision        = 'echoue';
                    $note->credits_obtenus = 0;
                }
            }
        });
    }

    // ─── Accesseurs pour affichage ────────────────────────────────
    public function getDecisionLabelAttribute(): string
    {
        return match($this->decision) {
            'valider'   => 'Valider',
            'ratrapage' => 'Ratrapage',
            'echoue'    => 'Échoué',
            default     => '—',
        };
    }

    public function getDecisionClassAttribute(): string
    {
        return match($this->decision) {
            'valider'   => 'dec-valider',
            'ratrapage' => 'dec-ratrapage',
            'echoue'    => 'dec-echoue',
            default     => '',
        };
    }

    public function getMoyenneCouleurAttribute(): string
    {
        if ($this->moyenne_annuelle === null) return '';
        if ($this->moyenne_annuelle >= 10)   return 'moy-green';
        if ($this->moyenne_annuelle >= 8)    return 'moy-orange';
        return 'moy-red';
    }
}
