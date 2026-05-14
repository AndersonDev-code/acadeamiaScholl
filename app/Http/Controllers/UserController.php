<?php
// app/Http/Controllers/UserController.php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\User;
use App\Models\Filiere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::whereIn('role', ['admin', 'enseignant'])
                     ->with('permissions');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) =>
                $q->where('name', 'like', "%$s%")
                  ->orWhere('email', 'like', "%$s%")
            );
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users       = $query->paginate(15)->withQueryString();
        $permissions = Permission::all()->groupBy('groupe');
        $filieres = Filiere::all();

        return view('users.index', compact('users', 'permissions','filieres'));
    }

    public function create()
    {
        $permissions = Permission::all()->groupBy('groupe');
        $filieres = Filiere::all();
        return view('users.create', compact('permissions','filieres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'prenom' => 'required|string|max:100',
            'role'  => 'required|in:admin,enseignant',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'prenom'  =>$request->prenom,
            'password' => Hash::make('password123'),
            'role'     => $request->role,
        ]);

        // Attribuer les permissions cochées
        if ($request->has('permissions')) {
            $sync = [];
            foreach ($request->permissions as $permId) {
                $sync[$permId] = ['accordee' => true];
            }
            $user->permissions()->sync($sync);
        }

        return redirect()->route('users.index')
            ->with('success', "Utilisateur {$user->name} créé. Mot de passe : password123");
    }

    /**
     * Met à jour les permissions d'un utilisateur.
     * Appelé depuis le panneau de droite sur la page users/index.
     */
    public function updatePermissions(Request $request, User $user)
    {
        // Récupérer les permissions cochées (tableau d'IDs)
        $permissionsIds = $request->input('permissions', []);

        // Construire le tableau de sync
        // Toutes les permissions existantes sont d'abord désactivées,
        // puis celles cochées sont activées
        $allPermissions = Permission::all();
        $sync = [];

        foreach ($allPermissions as $perm) {
            $sync[$perm->id] = [
                'accordee' => in_array((string)$perm->id, array_map('strval', $permissionsIds))
            ];
        }

        // Synchroniser
        $user->permissions()->sync($sync);

        // Vider le cache des permissions de cet utilisateur
        $user->load('permissions');

        return back()->with('success',
            "Permissions de {$user->name} mises à jour avec succès."
        );
    }

    public function toggleActif(User $user)
    {
        $user->update(['actif' => !$user->actif]);
        $statut = $user->fresh()->actif ? 'activé' : 'désactivé';
        return back()->with('success', "Compte de {$user->name} {$statut}.");
    }

    public function destroy(User $user)
    {
        $nom = $user->name;
        $user->delete();
        return redirect()->route('users.index')
            ->with('success', "Utilisateur {$nom} supprimé.");
    }
}
