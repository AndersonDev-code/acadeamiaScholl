<?php
// database/seeders/DatabaseSeeder.php
namespace Database\Seeders;

use App\Models\Cycle;
use App\Models\Etablissement;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\Matiere;
use App\Models\Niveau;
use App\Models\Permission;
use App\Models\Specialite;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Permissions système ─────────────────────────────────
        $perms = [
            ['groupe' => 'Gestion des Etudiants', 'name' => 'gestion_etudiants',    'label' => 'Gestion des Etudiants'],
            ['groupe' => 'Gestion des Etudiants', 'name' => 'creer_etudiants',      'label' => 'Créer, Modifier et supprimer les etudiant'],
            ['groupe' => 'Gestion des Etudiants', 'name' => 'gestion_notes',        'label' => 'Gestion des notes'],
            ['groupe' => 'Gestion des matiere',   'name' => 'voir_matieres',        'label' => 'Voir les matieres'],
            ['groupe' => 'Gestion des matiere',   'name' => 'creer_matieres',       'label' => 'Créer, Modifier et supprimer les matieres'],
            ['groupe' => 'Gestion des Filieres',  'name' => 'voir_filieres',        'label' => 'Voir les Filieres'],
            ['groupe' => 'Gestion des Filieres',  'name' => 'creer_filieres',       'label' => 'Créer, Modifier et supprimer les Filieres'],
            ['groupe' => 'Gestion des Specialite','name' => 'voir_specialites',     'label' => 'Voir les Specialites'],
            ['groupe' => 'Gestion des Specialite','name' => 'creer_specialites',    'label' => 'Créer, Modifier et supprimer les Specialites'],
        ];
        foreach ($perms as $p) Permission::create($p);

        // ── 2. Utilisateurs ────────────────────────────────────────
        $superAdmin = User::create([
            'name' => 'Super Administrateur', 'prenom' => 'Super', 'email' => 'superadmin@academia.cd',
            'password' => Hash::make('admin123'), 'role' => 'super_admin',
        ]);

        $enseignant1 = User::create([
            'name' => 'Prof. Jean Makaya', 'prenom' => 'Jean', 'email' => 'jean.makaya@academia.cd',
            'password' => Hash::make('password123'), 'role' => 'enseignant',
        ]);
        // Attribuer quelques permissions à l'enseignant
        $permIds = Permission::whereIn('name', ['gestion_notes', 'voir_matieres'])->pluck('id');
        foreach ($permIds as $id) {
            $enseignant1->permissions()->attach($id, ['accordee' => true]);
        }

        $enseignant2 = User::create([
            'name' => 'Prof. Marie Lombe', 'prenom' => 'Marie', 'email' => 'marie.lombe@academia.cd',
            'password' => Hash::make('password123'), 'role' => 'enseignant',
        ]);

        // ── 3. Structure académique ────────────────────────────────
        $ispcb = Etablissement::create(['nom' => 'ISPCB', 'code' => 'ISPCB', 'actif' => true]);
        $esgb  = Etablissement::create(['nom' => 'ESGB',  'code' => 'ESGB',  'actif' => true]);

        $licence = Cycle::create(['nom' => 'Licence', 'code' => 'LIC', 'duree_annees' => 3, 'etablissement_id' => $ispcb->id]);
        $master  = Cycle::create(['nom' => 'Master',  'code' => 'MST', 'duree_annees' => 2, 'etablissement_id' => $ispcb->id]);

        $infoFiliere = Filiere::create(['nom' => 'Informatique', 'code' => 'INFO', 'cycle'=>'Licence']);
        $gecoFiliere = Filiere::create(['nom' => 'Gestion & Commerce', 'code' => 'GECO', 'cycle'=>'Licence']);

        $genielog = Specialite::create(['nom' => 'Génie Logiciel',      'code' => 'GL',  'filiere_id' => $infoFiliere->id]);
        $reseaux  = Specialite::create(['nom' => 'Réseaux & Télécoms',  'code' => 'RT',  'filiere_id' => $infoFiliere->id]);
        $compta   = Specialite::create(['nom' => 'Comptabilité',        'code' => 'CPT', 'filiere_id' => $gecoFiliere->id]);

        $niv1 = Niveau::create([ 'numero' => 1, 'specialite_id' => $genielog->id]);
        $niv2 = Niveau::create([ 'numero' => 2, 'specialite_id' => $genielog->id]);
        $niv3 = Niveau::create([ 'numero' => 3, 'specialite_id' => $genielog->id]);

        // ── 4. Matières ────────────────────────────────────────────
        $matieres = [
            ['nom' => 'Programmation',          'code' => 'JSDII',  'coef' => 1, 'cred' => 10, 'niv' => $niv3->id, 'ens' => $enseignant1->id],
            ['nom' => 'Algorithmic',            'code' => 'QSFKI',  'coef' => 2, 'cred' => 20, 'niv' => $niv3->id, 'ens' => $enseignant1->id],
            ['nom' => 'Math',                   'code' => 'JSQDF',  'coef' => 2, 'cred' => 14, 'niv' => $niv3->id, 'ens' => $enseignant2->id],
            ['nom' => 'Base de Données',        'code' => 'BDINF',  'coef' => 2, 'cred' => 10, 'niv' => $niv3->id, 'ens' => $enseignant1->id],
            ['nom' => 'Réseaux',                'code' => 'RESEA',  'coef' => 1, 'cred' => 20, 'niv' => $niv3->id, 'ens' => $enseignant2->id],
            ['nom' => "Systèmes d'Exploitation",'code' => 'SYSEX',  'coef' => 1, 'cred' => 10, 'niv' => $niv3->id, 'ens' => $enseignant1->id],
        ];
        foreach ($matieres as $m) {
            Matiere::create([
                'nom' => $m['nom'], 'code' => $m['code'],
                'coefficient' => $m['coef'], 'credits' => $m['cred'],
                'semestre' => 'S1', 'niveau_id' => $m['niv'], 'enseignant_id' => $m['ens'],
            ]);
        }

        // ── 5. Étudiants ───────────────────────────────────────────
        $etudiantsData = [
            ['name' => 'ATEBA DU jean pascal',    'email' => 'ateba@student.cd',    'mat' => 'ED5GF93' , 'prenom'=>'jean'],
            ['name' => 'BIYELA Anderson Michel',  'email' => 'biyela@student.cd',   'mat' => 'ED5GF94', 'prenom'=>'Anderson'],
            ['name' => 'MUTOMBO Grace Laeticia',  'email' => 'mutombo@student.cd',  'mat' => 'ED5GF95', 'prenom'=>'Grace'],
            ['name' => 'LUKUSA Patrick Emmanuel', 'email' => 'lukusa@student.cd',   'mat' => 'ED5GF96', 'prenom'=>'Patrick'],
            ['name' => 'KABONGO Solange Marie',   'email' => 'kabongo@student.cd',  'mat' => 'ED5GF97', 'prenom'=>'Solange'],
        ];

        foreach ($etudiantsData as $d) {
            $user = User::create([
                'name' => $d['name'], 'prenom' => $d['prenom'], 'email' => $d['email'],
                'password' => Hash::make('password123'), 'role' => 'etudiant',
            ]);
            Etudiant::create([
                'user_id' => $user->id, 'niveau_id' => $niv3->id,
                'matricule' => $d['mat'],
                'sexe' => 'M',
            ]);
        }

        // Étudiant de démo (Jean Dupont du Figma)
        $jdUser = User::create([
            'name' => 'Jean Dupont', 'prenom' => 'Jean', 'email' => 'jean.dupont@student.cd',
            'password' => Hash::make('password123'), 'role' => 'etudiant',
        ]);
        Etudiant::create([
            'user_id' => $jdUser->id, 'niveau_id' => $niv3->id,
            'matricule' => 'OUHOCZ45', 'sexe' => 'M',
        ]);

        echo "\n✅ Données créées avec succès !\n";
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        echo "👤 Super Admin  :  superadmin@academia.cd / admin123\n";
        echo "👤 Enseignant   : jean.makaya\@academia.cd / password123\n";
        echo "👤 Étudiant     : jean.dupont\@student.cd / password123\n";
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    }
}
