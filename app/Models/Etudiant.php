<?php
// app/Models/Etudiant.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Etudiant extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'niveau_id', 'matricule',
        'date_naissance', 'sexe', 'nom_specialite','diplome','telephone',
    ];

    protected $casts = ['date_naissance' => 'date'];

    // ─── Relations ───────────────────────────────────────────────
    public function user()    { return $this->belongsTo(User::class); }
    public function niveau()  { return $this->belongsTo(Niveau::class); }
    public function notes()  
    { 
        return $this->hasMany(Note::class);
    }
    public function specialite()
    {
        return $this->belongsTo(Specialite::class);
    }

    // ─── Accesseurs pratiques ─────────────────────────────────────
    public function getNameAttribute(): string  { return $this->user->name  ?? ''; }
    public function getEmailAttribute(): string { return $this->user->email ?? ''; }

    public function getSpecialiteAttribute(): ?Specialite
    {
        return $this->niveau?->specialite;
    }

    public function getFiliereAttribute(): ?Filiere
    {
        return $this->niveau?->specialite?->filiere;
    }

    // ─── Bulletin complet ─────────────────────────────────────────
    public function getBulletin(string $annee): array
    {
        $notes = $this->notes()
            // ->where('annee_academique', $annee)
            ->with('matiere')
            ->get();

        $totalPoints = 0;
        $totalCoeffs = 0;
        $totalCredits = 0;
        $totalCreditsObtenus = 0;

        foreach ($notes as $note) {
            $coef    = $note->matiere->coefficient ?? 1;
            $credits = $note->matiere->credits ?? 0;

            if ($note->moyenne_annuelle !== null) {
                $totalPoints += $note->moyenne_annuelle * $coef;
                $totalCoeffs += $coef;
                $totalCredits += $credits;
                if ($note->decision === 'valider') {
                    $totalCreditsObtenus += $note->credits_obtenus;
                }
            }
        }

        $moyenneGenerale = $totalCoeffs > 0
            ? round($totalPoints / $totalCoeffs, 2)
            : 0;

        return [
            'notes'              => $notes,
            'moyenne_generale'   => $moyenneGenerale,
            'mention'            => self::getMention($moyenneGenerale),
            'total_credits'      => $totalCredits,
            'credits_obtenus'    => $totalCreditsObtenus,
            'decision_generale'  => $moyenneGenerale >= 10 ? 'Admis(e)' : 'Ajourné(e)',
        ];
    }

    public static function getMention(float $moy): array
    {
        $mentions = config('notes.mentions');
        foreach ($mentions as $m) {
            if ($moy >= $m['min']) {
                return $m;
            }
        }
        return ['label' => 'Insuffisant', 'color' => '#c62828'];
    }
}
