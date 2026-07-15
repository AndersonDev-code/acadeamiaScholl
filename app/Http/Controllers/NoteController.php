<?php
// app/Http/Controllers/NoteController.php
namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\Filiere; 
use App\Models\Niveau;
use App\Models\Specialite;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class NoteController extends Controller
{
    /**
     * Liste des matières pour choisir où saisir les notes
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Matiere::with('niveau.specialite.filiere', 'enseignant');

        if ($user->isEnseignant()) {
            $query->where('enseignant_id', $user->id);
        }
        if ($request->filled('niveau_id')) {
            $query->where('niveau_id', $request->niveau_id);
        }

        $matieres = $query->paginate(15);
        $niveaux  = Niveau::with('specialite.filiere')->get();
        $filieres  = Filiere::all();
        $specialites = Specialite::all();

        return view('notes.index', compact('matieres', 'niveaux','filieres','specialites'));
    }

    /**
     * Formulaire de saisie des notes pour une matière
     */
    public function saisie(Matiere $matiere, Request $request)
    {
        $annee = $request->get('annee', date('Y') . '-' . (date('Y') + 1));

        $niveau_id = $request->get('niveau_id', $matiere->niveau_id);
        // Étudiants du niveau
        $etudiants = Etudiant::where('niveau_id', $niveau_id)
            ->with('user')
            ->orderBy('matricule')
            ->get();

        // Notes existantes indexées par etudiant_id
        $notesExistantes = Note::where('matiere_id', $matiere->id)
            ->where('annee_academique', $annee)
            ->get()
            ->keyBy('etudiant_id');

        $niveaux = Niveau::with('specialite')->get();

        $annees = config('notes.annees');
        $filieres  = Filiere::all();

        return view('notes.saisie', compact(
            'matiere', 'etudiants', 'annee', 'annees', 'notesExistantes','filieres','niveaux'
        ));
    }

    /**
     * Enregistrement des notes en masse (tous les étudiants d'une matière)
     */
    public function storeMasse(Request $request, Matiere $matiere)
    {
        $request->validate([
            'annee_academique'        => 'required|string',
            'notes'                   => 'required|array',
            'notes.*.s1_cc'           => 'nullable|numeric|min:0|max:20',
            'notes.*.s1_tpe'          => 'nullable|numeric|min:0|max:20',
            'notes.*.s1_sn'           => 'nullable|numeric|min:0|max:20',
            'notes.*.s2_cc'           => 'nullable|numeric|min:0|max:20',
            'notes.*.s2_tpe'          => 'nullable|numeric|min:0|max:20',
            'notes.*.s2_sn'           => 'nullable|numeric|min:0|max:20',
        ]);

        $annee = $request->annee_academique;

        foreach ($request->notes as $etudiantId => $data) {
            Note::updateOrCreate(
                [
                    'etudiant_id'      => $etudiantId,
                    'matiere_id'       => $matiere->id,
                    'annee_academique' => $annee,
                ],
                [
                    's1_cc'  => $data['s1_cc']  ?? null,
                    's1_tpe' => $data['s1_tpe'] ?? null,
                    's1_sn'  => $data['s1_sn']  ?? null,
                    's2_cc'  => $data['s2_cc']  ?? null,
                    's2_tpe' => $data['s2_tpe'] ?? null,
                    's2_sn'  => $data['s2_sn']  ?? null,
                    // s1_moyenne, s2_moyenne, moyenne_annuelle, decision
                    // sont calculés automatiquement dans Note::booted()
                ]
            );
        }

        return redirect()->route('matieres.index')
            ->with('success', "Notes de « {$matiere->nom} » enregistrées avec succès.");
    }

    public function destroy(Note $note)
    {
        $note->delete();
        return back()->with('success', 'Note supprimée.');
    }


    public function genererPV(Matiere $matiere, Request $request)
{
    // 1. Récupération des paramètres (On utilise la même logique que dans saisie())
    // Important : On s'assure que niveau_id est celui de la matière si la requête est vide
    $niveau_id = $request->get('niveau_id', $matiere->niveau_id);
    
    // On récupère l'année. Si elle est vide, on prend l'année actuelle formatée
    $annee = $request->get('annee', date('Y') . '-' . (date('Y') + 1));
    
    // On vérifie le semestre
    $choix = $request->get('semestre'); 
    $semestre = ($choix == '1') ? 's1' : 's2'; 

    // 2. Chargement des relations
    $matiere->load(['niveau.specialite.filiere']);

    // 3. Récupération des étudiants (On simplifie la requête pour éviter les blocages)
    $etudiants = Etudiant::where('niveau_id', $niveau_id)
        ->with('user')
        ->get();

    // 4. Récupération des notes
    $notesExistantes = Note::where('matiere_id', $matiere->id)
        ->where('annee_academique', $annee)
        ->get()
        ->keyBy('etudiant_id');

//         dd([
//     'niveau_id_cherché' => $niveau_id,
//     'matiere_niveau_id' => $matiere->niveau_id,
//     'nb_etudiants_trouvés' => $etudiants->count(),
//     'tous_les_niveaux_etudiants' => Etudiant::pluck('niveau_id')->unique()->toArray()
// ]);

    // 5. Préparation des données pour la vue
    $data = [
        'matiere'         => $matiere,
        'etudiants'       => $etudiants->sortBy('user.name'),
        'notesExistantes' => $notesExistantes,
        'annee'           => $annee,
        'semestre'        => $semestre
    ];

    // 6. Génération du PDF
    $pdf = Pdf::loadView('notes.pv', $data);
    $pdf->setPaper('a4', 'portrait');

    // Nettoyage du nom de fichier (Remplace / par -)
    $anneeNettoye = str_replace(['/', '\\'], '-', $annee);
    $nomFichier = "PV_{$matiere->code}_{$semestre}_{$anneeNettoye}.pdf";

    return $pdf->stream($nomFichier);
}
}
