<?php
// app/Http/Controllers/BulletinController.php
namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\Request;
use App\Models\Filiere;

class BulletinController extends Controller
{
    public function show(Etudiant $etudiant, Request $request)
{
    // 1. Sécurité : Un étudiant ne voit que son propre bulletin
    if (auth()->user()->isEtudiant()) {
        $monEtudiant = auth()->user()->etudiant;
        if (!$monEtudiant || $monEtudiant->id !== $etudiant->id) abort(403);
    }

    // 2. Chargement des relations (Eager Loading)
    $etudiant->load('user', 'niveau.specialite.filiere.cycle.etablissement');

    // 3. Calcul automatique de l'année académique (Session)
    $moisActuel = (int)date('n'); // de 1 à 12
    $anneeActuelle = (int)date('Y');

    // Au Cameroun, l'année académique bascule généralement en Septembre (9)
    if ($moisActuel < 9) {
        $annee = ($anneeActuelle - 1) . '-' . $anneeActuelle;
    } else {
        $annee = $anneeActuelle . '-' . ($anneeActuelle + 1);
    }

    // 4. Récupération des données du bulletin pour cette année
    $bulletin = $etudiant->getBulletin($annee);
    $filieres = Filiere::orderBy('nom')->get();

    // 5. Retour à la vue avec uniquement le nécessaire
    return view('bulletins.show', compact('etudiant', 'bulletin', 'annee', 'filieres'));
}
}
